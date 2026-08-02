@extends('layouts.app')

@push('styles')
<style>
    .filter-card {
        background-color: var(--vz-card-bg);
    }
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between bg-galaxy-transparent">
            <h4 class="mb-sm-0">سجل المخالفات المركزية</h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('pharmacies.index') }}">الرئيسية</a></li>
                    <li class="breadcrumb-item active">المخالفات</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card filter-card mb-4">
            <div class="card-body">
                <form action="{{ route('violations.index') }}" method="GET" class="row g-3 align-items-end">
                    <div class="col-xl-2 col-md-4">
                        <label class="form-label">الصيدلية</label>
                        <select name="pharmacy_id" class="form-select select2">
                            <option value="">الكل</option>
                            @foreach($pharmacies as $pharmacy)
                            <option value="{{ $pharmacy->id }}" {{ request('pharmacy_id')==$pharmacy->id ? 'selected' :
                                '' }}>
                                {{ $pharmacy->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-xl-2 col-md-4">
                        <label class="form-label">الحالة</label>
                        <select name="status" class="form-select">
                            <option value="">الكل</option>
                            <option value="pending" {{ request('status')=='pending' ? 'selected' : '' }}>بانتظار إجراء
                            </option>
                            <option value="in_progress" {{ request('status')=='in_progress' ? 'selected' : '' }}>جاري
                                التنفيذ</option>
                            <option value="done" {{ request('status')=='done' ? 'selected' : '' }}>مُنفّذة</option>
                            <option value="cancelled" {{ request('status')=='cancelled' ? 'selected' : '' }}>ملغاة
                            </option>
                        </select>
                    </div>
                    <div class="col-xl-2 col-md-4">
                        <label class="form-label">الخطورة</label>
                        <select name="severity" class="form-select">
                            <option value="">الكل</option>
                            <option value="high" {{ request('severity')=='high' ? 'selected' : '' }}>خطيرة</option>
                            <option value="medium" {{ request('severity')=='medium' ? 'selected' : '' }}>متوسطة</option>
                            <option value="low" {{ request('severity')=='low' ? 'selected' : '' }}>بسيطة</option>
                        </select>
                    </div>
                    <div class="col-xl-2 col-md-4">
                        <label class="form-label">من تاريخ</label>
                        <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                    </div>
                    <div class="col-xl-2 col-md-4">
                        <label class="form-label">إلى تاريخ</label>
                        <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                    </div>
                    <div class="col-xl-2 col-md-4">
                        <button type="submit" class="btn btn-primary w-100"><i
                                class="ri-filter-2-line me-1 align-bottom"></i> تصفية</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th>الرقم</th>
                                <th>تاريخ التسجيل</th>
                                <th>الصيدلية</th>
                                <th>نوع المخالفة</th>
                                <th>الخطورة</th>
                                <th>الحالة</th>
                                <th>تمت بواسطة</th>
                                <th>إجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($violations as $violation)
                            <tr class="{{ $violation->isCancelled() ? 'opacity-50' : '' }}">
                                <td><span class="fw-semibold text-primary" dir="ltr">#{{ $violation->violation_number
                                        }}</span></td>
                                <td dir="ltr">{{ $violation->created_at->format('Y-m-d') }}</td>
                                <td>
                                    <a href="javascript:void(0);" class="text-body fw-medium open-offcanvas"
                                        data-url="{{ route('pharmacies.show', $violation->pharmacy_id) }}">
                                        {{ $violation->pharmacy->name ?? '-' }}
                                    </a>
                                </td>
                                <td>{{ $violation->type->name ?? '-' }}</td>
                                <td>
                                    @if($violation->severity === 'high')
                                    <span class="badge bg-danger">خطيرة</span>
                                    @elseif($violation->severity === 'medium')
                                    <span class="badge bg-warning">متوسطة</span>
                                    @else
                                    <span class="badge bg-success">بسيطة</span>
                                    @endif
                                </td>
                                <td>
                                    @if($violation->status === 'cancelled')
                                    <span class="badge bg-secondary-subtle text-secondary">ملغاة</span>
                                    @elseif($violation->status === 'pending')
                                    <span class="badge bg-danger-subtle text-danger">بانتظار إجراء</span>
                                    @elseif($violation->status === 'in_progress')
                                    <span class="badge bg-warning-subtle text-warning">جاري التنفيذ</span>
                                    @else
                                    <span class="badge bg-success-subtle text-success">مُنفّذة</span>
                                    @endif
                                </td>
                                <td>{{ $violation->user->name ?? '-' }}</td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-soft-info" title="سجل التغييرات"
                                        data-bs-toggle="modal" data-bs-target="#auditModal{{ $violation->id }}">
                                        <i class="ri-history-line"></i>
                                    </button>
                                </td>
                            </tr>

                            {{-- Modal سجل التغييرات --}}
                            <div class="modal fade" id="auditModal{{ $violation->id }}" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header bg-info-subtle">
                                            <h6 class="modal-title text-info">
                                                <i class="ri-history-line me-1"></i>سجل التغييرات (المخالفة #{{
                                                $violation->violation_number }})
                                            </h6>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body p-0">
                                            <div class="table-responsive">
                                                <table class="table table-sm table-nowrap align-middle mb-0">
                                                    <thead class="bg-light">
                                                        <tr>
                                                            <th>الإجراء</th>
                                                            <th>المستخدم</th>
                                                            <th>التاريخ والوقت</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @php
                                                        $audits = \App\Models\ViolationAudit::where('violation_id',
                                                        $violation->id)->orderBy('created_at', 'desc')->get();
                                                        @endphp
                                                        @forelse($audits as $audit)
                                                        <tr>
                                                            <td>
                                                                @if($audit->action === 'created')
                                                                <span
                                                                    class="badge bg-success-subtle text-success">إنشاء</span>
                                                                @elseif($audit->action === 'updated')
                                                                <span
                                                                    class="badge bg-warning-subtle text-warning">تحديث</span>
                                                                @elseif($audit->action === 'cancelled')
                                                                <span
                                                                    class="badge bg-secondary-subtle text-secondary">إلغاء</span>
                                                                @else
                                                                <span class="badge bg-info-subtle text-info">{{
                                                                    $audit->action }}</span>
                                                                @endif
                                                            </td>
                                                            <td>{{ collect($audit->new_values)->get('cancelled_by') ?
                                                                \App\Models\User::find(collect($audit->new_values)->get('cancelled_by'))->name
                                                                : ($audit->user->name ?? 'نظام') }}</td>
                                                            <td dir="ltr">{{ $audit->created_at->format('Y/m/d H:i') }}
                                                            </td>
                                                        </tr>
                                                        @empty
                                                        <tr>
                                                            <td colspan="3" class="text-center text-muted py-3">لا توجد
                                                                سجلات بعد</td>
                                                        </tr>
                                                        @endforelse
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">لا توجد مخالفات مسجلة</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $violations->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        if ($.fn.select2) {
            $('.select2').select2({
                theme: 'bootstrap-5'
            });
        }
    });
</script>
@endpush