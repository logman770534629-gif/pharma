<div>
    <div class="row g-3 mb-4 border-bottom pb-4">
        <div class="col-sm-6">
            <h6 class="text-muted text-uppercase fw-semibold mb-2">اسم الصيدلية</h6>
            <p class="fs-15 mb-0 fw-bold">{{ $pharmacy->name }}</p>
        </div>
        <div class="col-sm-6">
            <h6 class="text-muted text-uppercase fw-semibold mb-2">اسم المالك</h6>
            <p class="fs-15 mb-0 text-primary">{{ $pharmacy->owner_name }}
                @if($pharmacy->owner_qualification)
                <span class="badge bg-light text-dark">{{ $pharmacy->owner_qualification }}</span>
                @endif
            </p>
        </div>

        <div class="col-sm-6">
            <h6 class="text-muted text-uppercase fw-semibold mb-2">المديرية</h6>
            <p class="fs-14 mb-0">{{ $pharmacy->district->name ?? '-' }}</p>
        </div>

        <div class="col-sm-6">
            <h6 class="text-muted text-uppercase fw-semibold mb-2">العنوان</h6>
            <p class="fs-14 mb-0"><i class="ri-map-pin-line align-middle me-1 text-muted"></i> {{ $pharmacy->address }}
            </p>
        </div>

        <div class="col-sm-6">
            <h6 class="text-muted text-uppercase fw-semibold mb-2">رقم هاتف المالك</h6>
            <p class="fs-14 mb-0" dir="ltr">{{ $pharmacy->owner_phone ?: '-' }}</p>
        </div>

        <div class="col-sm-6">
            <h6 class="text-muted text-uppercase fw-semibold mb-2">حالة المزاولة</h6>
            <p class="fs-14 mb-0">
                @if($pharmacy->practice_status === 'exist')
                <span class="badge bg-success-subtle text-success">يمارس العمل</span>
                @elseif($pharmacy->practice_status === 'none')
                <span class="badge bg-secondary-subtle text-secondary">لا يمارس العمل</span>
                @else
                -
                @endif
            </p>
        </div>

        <div class="col-sm-6">
            <h6 class="text-muted text-uppercase fw-semibold mb-2">حالة الترخيص</h6>
            <p class="fs-14 mb-0">
                @if ($pharmacy->license_status == 'active' || $pharmacy->license_status == 'مرخص')
                <span class="badge bg-success-subtle text-success">مرخص</span>
                @elseif($pharmacy->license_status == 'pending' || $pharmacy->license_status == 'قيد المعاملة')
                <span class="badge bg-warning-subtle text-warning">قيد المعاملة</span>
                @elseif($pharmacy->license_status == 'new' || $pharmacy->license_status == 'جديد')
                <span class="badge bg-info-subtle text-info">جديد</span>
                @else
                <span class="badge bg-secondary-subtle text-secondary">{{ $pharmacy->license_status }}</span>
                @endif
            </p>
        </div>

        <div class="col-sm-6">
            <h6 class="text-muted text-uppercase fw-semibold mb-2">رقم الترخيص</h6>
            <p class="fs-14 mb-0 fw-semibold">{{ $pharmacy->license_number ?? '-' }}</p>
        </div>

        <div class="col-sm-6">
            <h6 class="text-muted text-uppercase fw-semibold mb-2">تاريخ الإصدار</h6>
            <p class="fs-14 mb-0" dir="ltr">{{ $pharmacy->issue_date ?? '-' }}</p>
        </div>

        <div class="col-sm-6">
            <h6 class="text-muted text-uppercase fw-semibold mb-2">تاريخ الانتهاء</h6>
            <p class="fs-14 mb-0" dir="ltr">{{ $pharmacy->expiry_date ?? '-' }}</p>
        </div>
    </div>

    @if(!$pharmacy->owner_phone || !$pharmacy->district_id)
    <div class="alert alert-info border-0 rounded-3 mb-4">
        <h6 class="alert-heading fw-bold mb-1">بيانات غير مكتملة</h6>
        <p class="mb-0 fs-13">
            هذه الصيدلية لا تحتوي على
            @if(!$pharmacy->owner_phone && !$pharmacy->district_id)
            رقم هاتف المالك أو المديرية.
            @elseif(!$pharmacy->owner_phone)
            رقم هاتف المالك.
            @else
            المديرية.
            @endif
            يمكنك استكمال البيانات من زر التعديل.
        </p>
    </div>
    @endif

    @if($pharmacy->notes)
    <div class="alert alert-warning border-0 rounded-3 mb-4">
        <h6 class="alert-heading fw-bold mb-1">ملاحظات إضافية</h6>
        <p class="mb-0 fs-13">{{ $pharmacy->notes }}</p>
    </div>
    @endif

    {{-- سجل المخالفات الحقيقي --}}
    <div class="d-flex align-items-center mb-3">
        <h6 class="card-title mb-0 flex-grow-1 text-danger">
            <i class="ri-alarm-warning-fill me-1"></i>
            سجل المخالفات
            @if($pharmacy->violations->count() > 0)
            <span class="badge bg-danger-subtle text-danger ms-1">{{ $pharmacy->violations->count() }}</span>
            @endif
        </h6>
        <div class="flex-shrink-0">
            @can('add violations')
            <a href="javascript:void(0);" data-url="{{ route('violations.create') }}" data-title="تسجيل مخالفة"
                class="btn btn-sm btn-soft-danger open-offcanvas-inner">
                <i class="ri-error-warning-line align-bottom"></i> إضافة مخالفة
            </a>
            @endcan
        </div>
    </div>

    @if($pharmacy->violations->count() > 0)
    <div class="card border-0 mb-3">
        <div class="card-body p-0">
            @foreach($pharmacy->violations->sortByDesc('created_at') as $violation)
            <div
                class="d-flex align-items-start border-bottom border-bottom-dashed p-3 {{ $loop->last ? 'border-0' : '' }} {{ $violation->isCancelled() ? 'opacity-50' : '' }}">
                {{-- أيقونة الخطورة --}}
                <div class="flex-shrink-0 avatar-sm me-3">
                    <div class="avatar-title rounded fs-20
                        @if($violation->isCancelled()) bg-secondary-subtle text-secondary
                        @elseif($violation->severity === 'high') bg-danger-subtle text-danger
                        @elseif($violation->severity === 'medium') bg-warning-subtle text-warning
                        @else bg-success-subtle text-success @endif">
                        @if($violation->isCancelled()) <i class="ri-close-circle-fill"></i>
                        @elseif($violation->severity === 'high') <i class="ri-alarm-warning-fill"></i>
                        @elseif($violation->severity === 'medium') <i class="ri-error-warning-fill"></i>
                        @else <i class="ri-information-fill"></i> @endif
                    </div>
                </div>

                <div class="flex-grow-1">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <h6
                            class="fs-14 mb-0 {{ $violation->isCancelled() ? 'text-decoration-line-through text-muted' : '' }}">
                            <span class="text-primary me-2 fw-semibold" dir="ltr">#{{ $violation->violation_number
                                }}</span>
                            {{ $violation->type->name ?? 'غير محدد' }}
                        </h6>
                        <div class="d-flex align-items-center gap-2">
                            {{-- badge الحالة --}}
                            @if($violation->status === 'cancelled')
                            <span class="badge bg-secondary-subtle text-secondary">ملغاة</span>
                            @elseif($violation->status === 'pending')
                            <span class="badge bg-danger-subtle text-danger">بانتظار إجراء</span>
                            @elseif($violation->status === 'in_progress')
                            <span class="badge bg-warning-subtle text-warning">جاري التنفيذ</span>
                            @else
                            <span class="badge bg-success-subtle text-success">مُنفّذة</span>
                            @endif

                            {{-- badge الخطورة --}}
                            @if(!$violation->isCancelled())
                            @if($violation->severity === 'high')
                            <span class="badge bg-danger">خطيرة</span>
                            @elseif($violation->severity === 'medium')
                            <span class="badge bg-warning">متوسطة</span>
                            @else
                            <span class="badge bg-success">بسيطة</span>
                            @endif
                            @endif
                        </div>
                    </div>

                    @if($violation->description)
                    <p class="text-muted mb-1 fs-13">{{ $violation->description }}</p>
                    @endif

                    @if($violation->action_taken)
                    <p class="mb-1 fs-13"><strong>الإجراء:</strong> {{ $violation->action_taken }}</p>
                    @endif

                    {{-- سبب الإلغاء --}}
                    @if($violation->isCancelled() && $violation->cancellation_reason)
                    <div class="alert alert-secondary border-0 py-1 px-2 mb-1 fs-12">
                        <i class="ri-information-line me-1"></i>
                        <strong>سبب الإلغاء:</strong> {{ $violation->cancellation_reason }}
                        @if($violation->cancelledByUser)
                        — بواسطة: {{ $violation->cancelledByUser->name }}
                        @endif
                        @if($violation->cancelled_at)
                        ({{ $violation->cancelled_at->format('Y/m/d') }})
                        @endif
                    </div>
                    @endif

                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <small class="text-muted">
                            <i class="ri-time-line me-1"></i>{{ $violation->created_at->format('Y/m/d') }}
                            @if($violation->user)
                            — بواسطة: {{ $violation->user->name }}
                            @endif
                        </small>

                        {{-- أزرار الإجراءات (لا تظهر للمخالفات الملغاة أو المنفذة) --}}
                        @if(!$violation->isCancelled())
                        <div class="d-flex gap-1">
                            {{-- زر تحديث الحالة --}}
                            @if($violation->status !== 'done')
                            @can('update violations')
                            <form action="{{ route('violations.update', $violation->id) }}" method="POST"
                                class="d-inline ajax-form">
                                @csrf
                                @method('PUT')
                                @if($violation->status === 'pending')
                                <input type="hidden" name="status" value="in_progress">
                                <button type="submit" class="btn btn-sm btn-soft-warning" title="نقل لجاري التنفيذ">
                                    <i class="ri-play-fill"></i>
                                </button>
                                @else
                                <input type="hidden" name="status" value="done">
                                <button type="submit" class="btn btn-sm btn-soft-success" title="تم التنفيذ">
                                    <i class="ri-check-fill"></i>
                                </button>
                                @endif
                            </form>
                            @endcan

                            {{-- زر إلغاء المخالفة --}}
                            @can('cancel violations')
                            <button type="button" class="btn btn-sm btn-soft-danger" title="إلغاء المخالفة"
                                data-bs-toggle="modal" data-bs-target="#cancelModal{{ $violation->id }}">
                                <i class="ri-close-circle-line"></i>
                            </button>
                            @endcan
                            @endif
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Modal إلغاء المخالفة --}}
            @if(!$violation->isCancelled() && $violation->status !== 'done')
            @can('cancel violations')
            <div class="modal fade" id="cancelModal{{ $violation->id }}" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <form action="{{ route('violations.cancel', $violation->id) }}" method="POST" class="ajax-form">
                            @csrf
                            @method('PUT')
                            <div class="modal-header bg-danger-subtle">
                                <h6 class="modal-title text-danger">
                                    <i class="ri-close-circle-line me-1"></i>إلغاء المخالفة
                                </h6>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="alert alert-warning border-0 fs-13 mb-3">
                                    <i class="ri-error-warning-fill me-1"></i>
                                    سيتم إلغاء المخالفة ولكنها <strong>ستبقى مرئية</strong> في السجل الرقابي.
                                    لن يتم حذفها نهائيًا.
                                </div>
                                <div class="mb-0">
                                    <label class="form-label">سبب الإلغاء <span class="text-danger">*</span></label>
                                    <textarea name="cancellation_reason" class="form-control" rows="3"
                                        placeholder="اكتب سبب إلغاء المخالفة..." required></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">تراجع</button>
                                <button type="submit" class="btn btn-danger">تأكيد الإلغاء</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @endcan
            @endif

            @endforeach
        </div>
    </div>
    @else
    <div class="card bg-light border-0">
        <div class="card-body text-center py-4">
            <i class="ri-shield-check-line fs-24 text-success"></i>
            <p class="text-muted mb-0 mt-2">لا توجد مخالفات مسجلة على هذه المنشأة ✅</p>
        </div>
    </div>
    @endif

    <div class="d-flex justify-content-end mt-4">
        <button type="button" class="btn btn-light" data-bs-dismiss="offcanvas">إغلاق</button>
    </div>
</div>

<script>
    document.querySelectorAll('.open-offcanvas-inner').forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault();
            let url = this.getAttribute('data-url');
            let title = this.getAttribute('data-title');

            const offcanvasBody = document.getElementById('dynamicOffcanvasBody');
            const offcanvasTitle = document.getElementById('dynamicOffcanvasLabel');

            offcanvasTitle.innerText = title;
            offcanvasBody.innerHTML = '<div class="text-center mt-5"><div class="spinner-border text-danger" role="status"></div></div>';

            fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(response => response.text())
                .then(html => {
                    offcanvasBody.innerHTML = html;
                    const loadedForms = offcanvasBody.querySelectorAll('form.ajax-form');
                    loadedForms.forEach(function (loadedForm) {
                        loadedForm.addEventListener('submit', function (ev) {
                            ev.preventDefault();
                            const form = ev.target;
                            const submitBtn = form.querySelector('button[type="submit"]');
                            const originalBtnText = submitBtn.innerHTML;
                            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> جاري الحفظ...';
                            submitBtn.disabled = true;
                            fetch(form.action, {
                                method: form.method || 'POST',
                                body: new FormData(form),
                                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                            }).then(async res => {
                                if (res.ok) { location.reload(); }
                                else {
                                    // إذا كان التقييم 422، استخراج رسائل الخطأ وعرضها
                                    if (res.status === 422) {
                                        const data = await res.json();
                                        let errorMsg = '';
                                        for (const key in data.errors) {
                                            errorMsg += data.errors[key].join('\\n') + '\\n';
                                        }
                                        alert('تأكد من إدخال البيانات المطلوبة:\\n' + errorMsg);
                                    } else {
                                        alert('حدث خطأ!');
                                    }
                                    submitBtn.innerHTML = originalBtnText;
                                    submitBtn.disabled = false;
                                }
                            });
                        });
                    });
                })
                .catch(() => {
                    offcanvasBody.innerHTML = '<div class="alert alert-danger">حدث خطأ أثناء تحميل البيانات.</div>';
                });
        });
    });
</script>
