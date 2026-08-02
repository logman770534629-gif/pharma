<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\ViolationSummaryResource;
use App\Models\Violation;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ViolationController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        abort_unless($request->user()->can('view violations'), 403);

        $status = trim((string) $request->query('status', ''));
        $severity = trim((string) $request->query('severity', ''));
        $search = trim((string) $request->query('search', ''));
        $perPage = min(max((int) $request->query('per_page', 15), 1), 100);

        $violations = Violation::query()
            ->with(['pharmacy:id,name', 'type:id,name', 'user:id,name'])
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->when($severity !== '', fn ($query) => $query->where('severity', $severity))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($innerQuery) use ($search) {
                    $innerQuery
                        ->where('violation_number', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhereHas('pharmacy', fn ($pharmacyQuery) => $pharmacyQuery->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('type', fn ($typeQuery) => $typeQuery->where('name', 'like', "%{$search}%"));
                });
            })
            ->orderByDesc('created_at')
            ->paginate($perPage)
            ->withQueryString();

        return ViolationSummaryResource::collection($violations)->additional([
            'meta' => [
                'filters' => [
                    'search' => $search !== '' ? $search : null,
                    'status' => $status !== '' ? $status : null,
                    'severity' => $severity !== '' ? $severity : null,
                ],
                'status_counts' => [
                    'pending' => Violation::where('status', 'pending')->count(),
                    'in_progress' => Violation::where('status', 'in_progress')->count(),
                    'done' => Violation::where('status', 'done')->count(),
                    'cancelled' => Violation::where('status', 'cancelled')->count(),
                ],
            ],
        ]);
    }
}
