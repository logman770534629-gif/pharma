<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StorePharmacyRequest;
use App\Http\Resources\Api\V1\PharmacyResource;
use App\Models\Pharmacy;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\JsonResponse;

class PharmacyController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        abort_unless($request->user()->can('view pharmacies'), 403);

        $status = Pharmacy::normalizeLicenseStatus($request->query('status'));
        $search = trim((string) $request->query('search', ''));
        $perPage = min(max((int) $request->query('per_page', 15), 1), 100);

        $pharmacies = Pharmacy::query()
            ->with('district')
            ->withCount('violations')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($innerQuery) use ($search) {
                    $innerQuery
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('owner_name', 'like', "%{$search}%")
                        ->orWhere('address', 'like', "%{$search}%")
                        ->orWhere('license_number', 'like', "%{$search}%");
                });
            })
            ->when(
                in_array($status, array_keys(Pharmacy::LICENSE_STATUS_LABELS), true),
                fn ($query) => $query->where('license_status', $status)
            )
            ->orderBy('name')
            ->paginate($perPage)
            ->withQueryString();

        return PharmacyResource::collection($pharmacies)->additional([
            'meta' => [
                'filters' => [
                    'search' => $search !== '' ? $search : null,
                    'status' => $status,
                ],
                'status_counts' => $this->statusCounts(),
            ],
        ]);
    }

    public function show(Request $request, Pharmacy $pharmacy): PharmacyResource
    {
        abort_unless($request->user()->can('view pharmacies'), 403);

        $pharmacy->load([
            'district',
            'employees',
            'violations.type',
            'violations.user',
        ])->loadCount('violations');

        return new PharmacyResource($pharmacy);
    }

    public function store(StorePharmacyRequest $request): JsonResponse
    {
        abort_unless($request->user()->can('add pharmacies'), 403);

        $pharmacy = Pharmacy::create($request->validated());
        $pharmacy->load('district')->loadCount('violations');

        return (new PharmacyResource($pharmacy))
            ->response()
            ->setStatusCode(201);
    }

    public function update(StorePharmacyRequest $request, Pharmacy $pharmacy): PharmacyResource
    {
        abort_unless($request->user()->can('edit pharmacies'), 403);

        $pharmacy->update($request->validated());
        $pharmacy->load('district')->loadCount('violations');

        return new PharmacyResource($pharmacy);
    }

    /**
     * @return array<string, int>
     */
    private function statusCounts(): array
    {
        $counts = [];

        foreach (array_keys(Pharmacy::LICENSE_STATUS_LABELS) as $status) {
            $counts[$status] = Pharmacy::where('license_status', $status)->count();
        }

        return $counts;
    }
}
