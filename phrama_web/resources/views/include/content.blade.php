<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex flex-wrap align-items-start gap-3">
                <div class="flex-grow-1">
                    <span class="badge bg-info-subtle text-info mb-2">قائمة تشغيلية مباشرة</span>
                    <h5 class="card-title mb-1">سجل الصيدليات</h5>
                    <p class="text-muted mb-0">عرض موحد لبيانات الترخيص والملاك والملاحظات والإجراءات السريعة.</p>
                </div>
                <div class="d-flex flex-wrap gap-2 registry-toolbar">
                    @can('add pharmacies')
                    <a href="javascript:void(0);" data-url="{{ route('pharmacies.create') }}"
                        data-title="إضافة صيدلية جديدة" class="btn btn-sm btn-primary registry-action-btn open-offcanvas">
                        <i class="ri-add-line align-bottom me-1"></i> إضافة جديد
                    </a>
                    @endcan
                    @can('add violations')
                    <a href="javascript:void(0);" data-url="{{ route('violations.create') }}"
                        data-title="تسجيل مخالفة سريعة" class="btn btn-sm btn-soft-danger registry-action-btn open-offcanvas">
                        <i class="ri-error-warning-line align-bottom me-1"></i> إضافة مخالفة سريعة
                    </a>
                    @endcan
                </div>
            </div>

            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div class="text-muted">
                        إجمالي النتائج الحالية:
                        <span class="fw-semibold text-dark">{{ number_format($pharmacies->count()) }}</span>
                    </div>
                    <div class="text-muted small">
                        يتم تحديث الجدول فورياً عبر البحث من أعلى الصفحة.
                    </div>
                </div>

                <table id="example" class="table table-bordered dt-responsive nowrap table-striped align-middle"
                    style="width:100%">
                    <thead>
                        <tr>
                            <th data-ordering="false">م</th>
                            <th data-ordering="false">المديرية</th>
                            <th data-ordering="false">اسم الصيدلية</th>
                            <th data-ordering="false">اسم المالك</th>
                            <th data-ordering="false">المؤهل</th>
                            <th>العنوان</th>
                            <th>الوضع القانوني</th>
                            <th>رقم الترخيص</th>
                            <th>تاريخ الإصدار</th>
                            <th>تاريخ الانتهاء</th>
                            <th>الملاحظات</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pharmacies as $pharmacy)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $pharmacy->district->name ?? '-' }}</td>
                            <td>
                                <span class="fw-medium">{{ $pharmacy->name }}</span>
                                @if ($pharmacy->violations_count > 0)
                                <span class="badge bg-danger-subtle text-danger ms-1">
                                    <i class="ri-alarm-warning-line align-bottom"></i>
                                    {{ $pharmacy->violations_count }}</span>
                                @endif
                            </td>
                            <td>{{ $pharmacy->owner_name }}</td>
                            <td>{{ $pharmacy->owner_qualification }}</td>
                            <td>{{ $pharmacy->address }}</td>
                            <td>
                                @if ($pharmacy->license_status === 'active')
                                <span class="badge bg-success-subtle text-success">مرخص</span>
                                @elseif($pharmacy->license_status === 'pending')
                                <span class="badge bg-warning-subtle text-warning">قيد المعاملة</span>
                                @elseif($pharmacy->license_status === 'new')
                                <span class="badge bg-info-subtle text-info">جديد</span>
                                @elseif($pharmacy->license_status === 'expired')
                                <span class="badge bg-danger-subtle text-danger">منتهي</span>
                                @else
                                <span class="badge bg-secondary-subtle text-secondary">{{ $pharmacy->license_status_label ?? $pharmacy->license_status }}</span>
                                @endif
                            </td>
                            <td>{{ $pharmacy->license_number ?? '-' }}</td>
                            <td dir="ltr">{{ optional($pharmacy->issue_date)->format('Y-m-d') ?? '-' }}</td>
                            <td dir="ltr">{{ optional($pharmacy->expiry_date)->format('Y-m-d') ?? '-' }}</td>
                            <td>{{ Str::limit($pharmacy->notes, 20) }}</td>
                            <td>
                                <div class="dropdown d-inline-block">
                                    <button class="btn btn-soft-secondary btn-sm dropdown" type="button"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="ri-more-fill align-middle"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        @can('delete pharmacies')
                                        <li class="dropdown-item p-0">
                                            <form action="{{ route('pharmacies.destroy', $pharmacy->id) }}"
                                                method="POST" id="delete-form-{{ $pharmacy->id }}"
                                                style="display: none;">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                            <a href="javascript:void(0);" class="dropdown-item text-danger"
                                                onclick="if(confirm('هل أنت متأكد من حذف هذه الصيدلية؟')) { document.getElementById('delete-form-{{ $pharmacy->id }}').submit(); }">
                                                <i class="ri-delete-bin-5-fill align-bottom me-2 text-danger"></i>
                                                حذف
                                            </a>
                                        </li>
                                        @endcan
                                        @can('edit pharmacies')
                                        <li><a href="javascript:void(0);"
                                                data-url="{{ route('pharmacies.edit', $pharmacy->id) }}"
                                                class="dropdown-item edit-item-btn open-offcanvas"><i
                                                    class="ri-pencil-fill align-bottom me-2 text-muted"></i>
                                                تعديل</a></li>
                                        @endcan
                                        <li><a href="javascript:void(0);"
                                                data-url="{{ route('pharmacies.show', $pharmacy->id) }}"
                                                class="dropdown-item text-info open-offcanvas"><i
                                                    class="ri-eye-fill align-bottom me-2"></i> عرض التفاصيل</a></li>
                                        @role('super-admin')
                                        <li><a href="javascript:void(0);"
                                                data-url="{{ route('pharmacies.violation-record', $pharmacy->id) }}"
                                                data-title="سجل المخالفات"
                                                class="dropdown-item text-warning open-offcanvas"><i
                                                    class="ri-file-list-3-fill align-bottom me-2 text-warning"></i> سجل
                                                المخالفات </a></li>
                                        @endrole
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="12" class="text-center py-5">
                                <div class="d-inline-flex flex-column align-items-center gap-2 text-muted">
                                    <span class="avatar-md rounded-circle bg-light text-info d-inline-flex align-items-center justify-content-center fs-2">
                                        <i class="ri-inbox-archive-line"></i>
                                    </span>
                                    <span class="fw-semibold text-dark">لا توجد بيانات مسجلة حتى الآن</span>
                                    <span>جرّب تغيير حالة التصفية أو أضف منشأة جديدة.</span>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Offcanvas Component -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="dynamicOffcanvas" aria-labelledby="dynamicOffcanvasLabel"
    style="width: 50%;">
    <div class="offcanvas-header bg-light border-bottom">
        <h5 class="offcanvas-title" id="dynamicOffcanvasLabel">Loading...</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body" id="dynamicOffcanvasBody">
        <div class="text-center mt-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    (function () {
        var offcanvasElement = document.getElementById('dynamicOffcanvas');
        if (!offcanvasElement) return;

        var bsOffcanvas = new bootstrap.Offcanvas(offcanvasElement);
        var offcanvasBody = document.getElementById('dynamicOffcanvasBody');
        var offcanvasTitle = document.getElementById('dynamicOffcanvasLabel');

        document.addEventListener('click', function (e) {
            var btn = e.target.closest('.open-offcanvas');
            if (!btn) return;

            e.preventDefault();
            e.stopPropagation();

            var url = btn.getAttribute('data-url') || btn.getAttribute('href');
            var title = btn.getAttribute('data-title') || 'تفاصيل الصيدلية';

            offcanvasTitle.innerText = title;
            offcanvasBody.innerHTML =
                '<div class="text-center mt-5"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>';

            // Clean up old dynamic modals before loading new ones
            document.querySelectorAll('.dynamic-offcanvas-modal').forEach(function (m) { m.remove(); });

            bsOffcanvas.show();

            fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
                .then(function (response) {
                    return response.text();
                })
                .then(function (html) {
                    offcanvasBody.innerHTML = html;

                    // جلب النماذج قبل نقلها للجسم (لأنها قد تكون داخل الـ Modals)
                    var loadedForms = offcanvasBody.querySelectorAll('form.ajax-form');

                    // Move any modals to the body to fix z-index and backdrop issues
                    var modals = offcanvasBody.querySelectorAll('.modal');
                    modals.forEach(function (modal) {
                        modal.classList.add('dynamic-offcanvas-modal');
                        document.body.appendChild(modal);
                    });

                    var scripts = offcanvasBody.querySelectorAll('script');
                    for (var i = 0; i < scripts.length; i++) {
                        var oldScript = scripts[i];
                        var newScript = document.createElement('script');
                        for (var j = 0; j < oldScript.attributes.length; j++) {
                            newScript.setAttribute(oldScript.attributes[j].name, oldScript.attributes[j].value);
                        }
                        newScript.appendChild(document.createTextNode(oldScript.innerHTML));
                        oldScript.parentNode.replaceChild(newScript, oldScript);
                    }

                    // ربط أحداث الإرسال بالنماذج التي جلبناها مسبقاً
                    loadedForms.forEach(function (form) {
                        form.addEventListener('submit', handleAjaxFormSubmit);
                    });
                })
                .catch(function (error) {
                    offcanvasBody.innerHTML =
                        '<div class="alert alert-danger">حدث خطأ أثناء تحميل البيانات.</div>';
                    console.error('Error:', error);
                });
        });

        function handleAjaxFormSubmit(e) {
            e.preventDefault();
            var form = e.target;
            var submitBtn = form.querySelector('button[type="submit"]');
            var originalBtnText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> جاري الحفظ...';
            submitBtn.disabled = true;
            fetch(form.action, {
                method: form.method || 'POST',
                body: new FormData(form),
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
                .then(function (response) {
                    if (response.ok) {
                        location.reload();
                    } else if (response.status === 422) {
                        return response.json().then(function (data) {
                            var html = '<div class="alert alert-danger"><ul class="mb-0">';
                            for (var key in data.errors) {
                                data.errors[key].forEach(function (msg) {
                                    html += '<li>' + msg + '</li>';
                                });
                            }
                            html += '</ul></div>';
                            var container = form.querySelector('.form-errors');
                            if (!container) {
                                container = document.createElement('div');
                                container.className = 'form-errors mb-3';
                                form.prepend(container);
                            }
                            container.innerHTML = html;
                            submitBtn.innerHTML = originalBtnText;
                            submitBtn.disabled = false;
                        });
                    } else {
                        alert('حدث خطأ غير متوقع!');
                        submitBtn.innerHTML = originalBtnText;
                        submitBtn.disabled = false;
                    }
                })
                .catch(function () {
                    submitBtn.innerHTML = originalBtnText;
                    submitBtn.disabled = false;
                });
        }

        if (typeof jQuery !== 'undefined' && jQuery.fn.DataTable) {
            if (jQuery.fn.DataTable.isDataTable('#example')) {
                jQuery('#example').DataTable().destroy();
            }
            var table = jQuery('#example').DataTable({
                dom: 'rt',
                pageLength: -1,
                lengthMenu: [
                    [25, 50, 100, -1],
                    [25, 50, 100, "الكل"]
                ],
                language: {
                    search: "بحث:",
                    lengthMenu: "عرض _MENU_ صيدلية",
                    info: "عرض _START_ إلى _END_ من _TOTAL_ صيدلية",
                    infoEmpty: "لا توجد بيانات",
                    emptyTable: "لا توجد بيانات مسجلة",
                    zeroRecords: "لا توجد نتائج مطابقة",
                    paginate: {
                        previous: "السابق",
                        next: "التالي"
                    }
                },
                ordering: true,
                responsive: true
            });

            var searchInput = document.getElementById('header-search-input');
            var closeBtn = document.getElementById('search-close-btn');

            if (searchInput) {
                searchInput.addEventListener('input', function () {
                    table.search(this.value).draw();
                    if (closeBtn) {
                        closeBtn.classList.toggle('d-none', this.value.length === 0);
                    }
                });
                searchInput.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter') e.preventDefault();
                });
            }

            if (closeBtn) {
                closeBtn.addEventListener('click', function () {
                    searchInput.value = '';
                    table.search('').draw();
                    closeBtn.classList.add('d-none');
                    searchInput.focus();
                });
            }
        }
    })();
</script>
@endpush
