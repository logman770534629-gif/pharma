<div class="p-3">
    <!-- بيانات الصيدلية الأساسية -->
    <div class="card border border-primary-subtle shadow-none mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <h5 class="fs-15 mb-2 text-primary">
                        <i class="ri-store-2-fill align-middle me-2"></i>{{ $pharmacy->name }}
                    </h5>
                    <p class="mb-1 text-muted"><strong>المالك:</strong> {{ $pharmacy->owner_name }}
                        ({{ $pharmacy->owner_qualification }})</p>
                    <p class="mb-0 text-muted"><strong>العنوان:</strong> {{ $pharmacy->district->name ?? 'غير محدد' }} -
                        {{ $pharmacy->address }}</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-1 text-muted"><strong>رقم الترخيص:</strong> <span class="badge bg-secondary">{{
                            $pharmacy->license_number ?? 'لا يوجد' }}</span></p>
                    <p class="mb-0 text-muted"><strong>حالة الترخيص:</strong>
                        @if ($pharmacy->license_status == 'active' || $pharmacy->license_status == 'مرخص')
                        <span class="badge bg-success-subtle text-success">مرخص</span>
                        @elseif($pharmacy->license_status == 'pending' || $pharmacy->license_status == 'قيد المعاملة')
                        <span class="badge bg-warning-subtle text-warning">قيد المعاملة</span>
                        @else
                        <span class="badge bg-info-subtle text-info">{{ $pharmacy->license_status }}</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- ترويسة زر الطباعة -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="card-title mb-0 fs-14 fw-bold">سجل المخالفات المسجلة</h6>
        <a href="{{ route('pharmacies.violation-record.print', $pharmacy->id) }}" target="_blank"
            class="btn btn-danger btn-sm">
            <i class="ri-printer-fill align-middle me-1"></i> طباعة / حفظ PDF
        </a>
    </div>

    <!-- جدول المخالفات -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle table-sm">
            <thead class="table-light">
                <tr>
                    <th>م</th>
                    <th>التاريخ</th>
                    <th>نوع المخالفة</th>
                    <th>الخطورة</th>
                    <th>الحالة</th>
                    <th>مسجل المخالفة</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pharmacy->violations as $violation)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td dir="ltr" class="text-end">{{ $violation->created_at->format('Y-m-d') }}<br><small
                            class="text-muted">{{ $violation->created_at->format('H:i') }}</small></td>
                    <td>
                        <span class="fw-medium">{{ $violation->type->name ?? 'غير محدد' }}</span>
                        @if($violation->description)
                        <br><small class="text-muted">{{ Str::limit($violation->description, 50) }}</small>
                        @endif
                    </td>
                    <td>
                        @if($violation->severity == 'high') <span class="badge bg-danger">عالية</span>
                        @elseif($violation->severity == 'medium') <span class="badge bg-warning text-dark">متوسطة</span>
                        @else <span class="badge bg-info">منخفضة</span> @endif
                    </td>
                    <td>
                        @if($violation->status == 'pending')
                        <span class="badge bg-warning-subtle text-warning"><i class="ri-time-line me-1"></i>قيد
                            الانتظار</span>
                        @elseif($violation->status == 'in_progress')
                        <span class="badge bg-info-subtle text-info"><i class="ri-loader-4-line me-1"></i>جاري
                            التنفيذ</span>
                        @elseif($violation->status == 'done')
                        <span class="badge bg-success-subtle text-success"><i
                                class="ri-check-line me-1"></i>مكتملة</span>
                        @elseif($violation->status == 'cancelled')
                        <span class="badge bg-danger-subtle text-danger"><i class="ri-close-line me-1"></i>ملغاة</span>
                        @endif
                    </td>
                    <td>{{ $violation->user->name ?? 'مجهول' }}</td>
                </tr>
                @if($violation->action_taken || ($violation->status == 'cancelled' && $violation->cancellation_reason))
                <tr>
                    <td colspan="6" class="bg-light">
                        @if($violation->action_taken)
                        <strong>الإجراء المتخذ:</strong> <span class="text-success">{{ $violation->action_taken
                            }}</span><br>
                        @endif
                        @if($violation->status == 'cancelled' && $violation->cancellation_reason)
                        <strong>سبب الإلغاء:</strong> <span class="text-danger">{{ $violation->cancellation_reason
                            }}</span> (بواسطة: {{ $violation->cancelledByUser->name ?? 'مجهول' }})
                        @endif
                    </td>
                </tr>
                @endif
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">لا توجد مخالفات مسجلة لهذه الصيدلية.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>