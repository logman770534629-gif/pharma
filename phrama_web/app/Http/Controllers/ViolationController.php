<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Violation;
use App\Models\Pharmacy;
use App\Models\ViolationType;

class ViolationController extends Controller
{
    public function index(Request $request)
    {
        $query = Violation::with(['pharmacy', 'type', 'user', 'cancelledByUser']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('severity')) {
            $query->where('severity', $request->severity);
        }

        if ($request->filled('pharmacy_id')) {
            $query->where('pharmacy_id', $request->pharmacy_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $violations = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        $pharmacies = Pharmacy::select('id', 'name')->orderBy('name')->get();
        $violationTypes = ViolationType::all();

        return view('violations.index', compact('violations', 'pharmacies', 'violationTypes'));
    }
}