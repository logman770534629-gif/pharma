<?php

namespace App\Http\Controllers;

use App\Models\Pharmacy;
use App\Models\Violation;
use App\Models\District;
use App\Models\ViolationType;
use Illuminate\Http\Request;
use App\Imports\PharmacyImport;
use Maatwebsite\Excel\Facades\Excel;

class PharmacyController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');
        $totalPharmacies = Pharmacy::count();

        $statusMap = [
            'active' => ['active', 'مرخص'],
            'pending' => ['pending', 'قيد المعاملة'],
            'new' => ['new', 'جديد'],
            'expired' => ['expired', 'منتهي', 'غير مرخص'],
        ];

        $pharmacies = Pharmacy::with('district')
            ->withCount('violations')
            ->when($search, function ($query, $search) {
            return $query->where('name', 'like', "%{$search}%")
            ->orWhere('owner_name', 'like', "%{$search}%")
            ->orWhere('address', 'like', "%{$search}%")
            ->orWhere('license_number', 'like', "%{$search}%");
        })
            ->when($status && isset($statusMap[$status]), function ($query) use ($status, $statusMap) {
            return $query->whereIn('license_status', $statusMap[$status]);
        })
            ->orderBy('name')->get();

        $statusCounts = [];
        foreach ($statusMap as $key => $values) {
            $statusCounts[$key] = Pharmacy::whereIn('license_status', $values)->count();
        }

        return view('pharmacies.index', compact('pharmacies', 'statusCounts', 'totalPharmacies'));
    }

    public function create()
    {
        $districts = District::orderBy('name')->get();
        return view('pharmacies/create_pharmacy', compact('districts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pharmacy_name' => 'required',
            'owner_name' => 'required',
            'owner_phone' => 'required',
            'license_status' => 'required',
        ]);

        $data = [
            'name' => $request->input('pharmacy_name') ?? $request->input('name'),
            'address' => $request->input('address'),
            'district_id' => $request->input('district_id') ?: null,
            'owner_name' => $request->input('owner_name'),
            'owner_phone' => $request->input('owner_phone'),
            'owner_qualification' => $request->input('owner_qualification'),
            'practice_status' => $request->input('practice_status'),
            'license_status' => $request->input('license_status'),
            'license_number' => $request->input('license_number'),
            'issue_date' => $request->input('issue_date'),
            'expiry_date' => $request->input('expiry_date'),
            'notes' => $request->input('notes'),
        ];

        Pharmacy::create(array_filter($data, function ($v) {
            return $v !== null;
        }));

        return redirect()->route('pharmacies.index')->with('success', 'تمت إضافة الصيدلية بنجاح!');
    }

    public function send(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:20480',
        ]);

        Excel::import(new PharmacyImport, $request->file('file'));

        return redirect()->back()->with('success', 'تم استيراد الملف بنجاح.');
    }

    public function show($id)
    {
        $pharmacy = Pharmacy::with(['violations.type', 'violations.user', 'district'])->findOrFail($id);

        return view('pharmacies.detail', compact('pharmacy'));
    }

    public function edit($id)
    {
        $pharmacy = Pharmacy::findOrFail($id);
        $districts = District::orderBy('name')->get();

        return view('pharmacies.edit_pharmacy', compact('pharmacy', 'districts'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'owner_name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
        ]);

        $pharmacy = Pharmacy::findOrFail($id);

        $pharmacy->update([
            'name' => $request->input('name'),
            'address' => $request->input('address'),
            'district_id' => $request->input('district_id') ?: null,
            'owner_name' => $request->input('owner_name'),
            'owner_phone' => $request->input('owner_phone'),
            'owner_qualification' => $request->input('owner_qualification'),
            'practice_status' => $request->input('practice_status'),
            'license_status' => $request->input('license_status'),
            'license_number' => $request->input('license_number'),
            'issue_date' => $request->input('issue_date'),
            'expiry_date' => $request->input('expiry_date'),
            'notes' => $request->input('notes'),
        ]);

        return redirect()->route('pharmacies.index')->with('success', 'تم تحديث بيانات الصيدلية بنجاح');
    }

    public function destroy($id)
    {
        Pharmacy::findOrFail($id)->delete();
        return redirect()->route('pharmacies.index')->with('success', 'تم حذف الصيدلية بنجاح');
    }

    // ─── المخالفات ───

    public function addViolation()
    {
        $violationTypes = ViolationType::all();
        return view('pharmacies.add_violation', compact('violationTypes'));
    }

    public function storeViolation(Request $request)
    {
        $request->validate([
            'pharmacy_id' => 'required|exists:pharmacies,id',
            'violation_type_id' => 'required|exists:violation_types,id',
            'severity' => 'required|in:high,medium,low',
            'description' => 'nullable|string',
        ]);

        Violation::create([
            'pharmacy_id' => $request->input('pharmacy_id'),
            'violation_type_id' => $request->input('violation_type_id'),
            'description' => $request->input('description'),
            'severity' => $request->input('severity'),
            'status' => 'pending',
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('pharmacies.index')->with('success', 'تم تسجيل المخالفة بنجاح');
    }

    public function updateViolation(Request $request, $id)
    {
        $violation = Violation::findOrFail($id);

        $request->validate([
            'status' => 'required|in:pending,in_progress,done',
            'action_taken' => 'nullable|string',
        ]);

        $data = [
            'status' => $request->input('status'),
            'action_taken' => $request->input('action_taken'),
        ];

        if ($request->input('status') === 'done' && !$violation->closed_at) {
            $data['closed_at'] = now();
        }

        $violation->update($data);

        return redirect()->back()->with('success', 'تم تحديث حالة المخالفة');
    }

    public function cancelViolation(Request $request, $id)
    {
        $violation = Violation::findOrFail($id);

        // لا يمكن إلغاء مخالفة تم تنفيذها أو ملغاة مسبقًا
        if (in_array($violation->status, ['done', 'cancelled'])) {
            return redirect()->back()->with('error', 'لا يمكن إلغاء هذه المخالفة');
        }

        $request->validate([
            'cancellation_reason' => 'required|string|max:500',
        ]);

        $violation->update([
            'status' => 'cancelled',
            'cancelled_by' => auth()->id(),
            'cancelled_at' => now(),
            'cancellation_reason' => $request->input('cancellation_reason'),
        ]);

        return redirect()->back()->with('success', 'تم إلغاء المخالفة بنجاح');
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:pharmacies,id',
        ]);

        Pharmacy::whereIn('id', $request->input('ids'))->each(function ($pharmacy) {
            $pharmacy->delete();
        });

        return response()->json(['success' => true, 'message' => 'تم حذف الصيدليات المحددة بنجاح']);
    }

    // ─── سجل المخالفات (الكامل) ───

    public function violationRecord($id)
    {
        // هذه الدالة ستعرض السجل في نافذة (Offcanvas المعتمدة في النظام) الدخول محمي بمسار super-admin
        $pharmacy = Pharmacy::with(['district', 'violations' => function ($query) {
            $query->orderBy('created_at', 'desc')->with(['type', 'user', 'cancelledByUser']);
        }])->findOrFail($id);

        return view('pharmacies.violation_record', compact('pharmacy'));
    }

    public function printViolationRecord($id)
    {
        // هذه الدالة ستعرض صفحة الطباعة المخصصة، محمي بمسار super-admin
        $pharmacy = Pharmacy::with(['district', 'violations' => function ($query) {
            $query->orderBy('created_at', 'desc')->with(['type', 'user', 'cancelledByUser']);
        }])->findOrFail($id);

        return view('pharmacies.print_violation_record', compact('pharmacy'));
    }
}
