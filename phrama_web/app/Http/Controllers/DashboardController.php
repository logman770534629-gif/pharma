<?php

namespace App\Http\Controllers;

use App\Models\Pharmacy;
use App\Models\Violation;
use App\Models\District;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // إحصائيات الصيدليات
        $totalPharmacies = Pharmacy::count();
        $activePharmacies = Pharmacy::whereIn('license_status', ['active', 'مرخص'])->count();
        $pendingPharmacies = Pharmacy::whereIn('license_status', ['pending', 'قيد المعاملة'])->count();
        $expiredPharmacies = Pharmacy::whereIn('license_status', ['expired', 'منتهي', 'غير مرخص'])->count();
        $newPharmacies = Pharmacy::whereIn('license_status', ['new', 'جديد'])->count();

        // إحصائيات المخالفات
        $totalViolations = Violation::count();
        $highSeverity = Violation::where('severity', 'high')->count();
        $mediumSeverity = Violation::where('severity', 'medium')->count();
        $lowSeverity = Violation::where('severity', 'low')->count();
        $cancelledViolations = Violation::where('status', 'cancelled')->count();

        // المخالفات خلال الأشهر الستة الماضية (للرسم البياني)
        $sixMonthsAgo = Carbon::now()->subMonths(5)->startOfMonth();
        $monthExpression = DB::connection()->getDriverName() === 'sqlite'
            ? 'strftime("%Y-%m", created_at)'
            : 'DATE_FORMAT(created_at, "%Y-%m")';

        $violationsPerMonth = Violation::select(
            DB::raw($monthExpression . ' as month'),
            DB::raw('count(*) as count')
        )
            ->where('created_at', '>=', $sixMonthsAgo)
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('count', 'month')
            ->toArray();

        // تعبئة الأشهر الفارغة إن وجدت
        $chartMonths = [];
        $chartData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i)->format('Y-m');
            $chartMonths[] = Carbon::now()->subMonths($i)->translatedFormat('F Y');
            $chartData[] = $violationsPerMonth[$month] ?? 0;
        }

        // توزيع الصيدليات حسب المديريات (للرسم البياني)
        $pharmaciesByDistrict = District::has('pharmacies')->withCount('pharmacies')->get();
        $districtLabels = $pharmaciesByDistrict->pluck('name')->toArray();
        $districtData = $pharmaciesByDistrict->pluck('pharmacies_count')->toArray();

        return view('dashboard.index', compact(
            'totalPharmacies', 'activePharmacies', 'pendingPharmacies', 'expiredPharmacies', 'newPharmacies',
            'totalViolations', 'highSeverity', 'mediumSeverity', 'lowSeverity', 'cancelledViolations',
            'chartMonths', 'chartData',
            'districtLabels', 'districtData'
        ));
    }
}
