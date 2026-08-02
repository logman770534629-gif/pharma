<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h5 class="card-title mb-0 flex-grow-1">
                    <i class="ri-user-settings-line me-1"></i> إدارة المستخدمين
                </h5>
                <span class="badge bg-primary-subtle text-primary fs-12">{{ $users->count() }} مستخدم</span>
            </div>

            <div class="card-body">
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="ri-check-double-line me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="ri-error-warning-line me-1"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                <table id="users-table" class="table table-bordered dt-responsive nowrap table-striped align-middle"
                    style="width:100%">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>الاسم</th>
                            <th>البريد الإلكتروني</th>
                            <th>الدور</th>
                            <th>تاريخ الإنشاء</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-xs me-2 flex-shrink-0">
                                        <div
                                            class="avatar-title rounded-circle bg-{{ $user->roles->first() ? ($user->roles->first()->name === 'super-admin' ? 'danger' : 'info') : 'secondary' }}-subtle text-{{ $user->roles->first() ? ($user->roles->first()->name === 'super-admin' ? 'danger' : 'info') : 'secondary' }}">
                                            {{ mb_substr($user->name, 0, 1) }}
                                        </div>
                                    </div>
                                    <span class="fw-medium">{{ $user->name }}</span>
                                    @if($user->id === auth()->id())
                                    <span class="badge bg-primary-subtle text-primary ms-1">أنت</span>
                                    @endif
                                </div>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if($user->roles->isEmpty())
                                <span class="badge bg-secondary-subtle text-secondary">بدون دور</span>
                                @else
                                @foreach($user->roles as $role)
                                @if($role->name === 'super-admin')
                                <span class="badge bg-danger-subtle text-danger">
                                    <i class="ri-shield-star-line me-1"></i>مدير عام
                                </span>
                                @elseif($role->name === 'pharmacist')
                                <span class="badge bg-info-subtle text-info">
                                    <i class="ri-capsule-line me-1"></i>صيدلي
                                </span>
                                @else
                                <span class="badge bg-warning-subtle text-warning">{{ $role->name }}</span>
                                @endif
                                @endforeach
                                @endif
                            </td>
                            <td dir="ltr">{{ $user->created_at->format('Y-m-d') }}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="javascript:void(0);" data-url="{{ route('users.edit', $user->id) }}"
                                        data-title="تعديل دور: {{ $user->name }}"
                                        class="btn btn-sm btn-soft-primary open-offcanvas">
                                        <i class="ri-pencil-fill"></i>
                                    </a>
                                    @if($user->id !== auth()->id())
                                    <form action="{{ route('users.destroy', $user->id) }}" method="POST"
                                        onsubmit="return confirm('هل أنت متأكد من حذف هذا المستخدم؟')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-soft-danger">
                                            <i class="ri-delete-bin-5-fill"></i>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Offcanvas Component -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="dynamicOffcanvas" aria-labelledby="dynamicOffcanvasLabel"
    style="width: 40%;">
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
            var title = btn.getAttribute('data-title') || 'تعديل الدور';

            offcanvasTitle.innerText = title;
            offcanvasBody.innerHTML =
                '<div class="text-center mt-5"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>';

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
                    var loadedForm = offcanvasBody.querySelector('form.ajax-form');
                    if (loadedForm) {
                        loadedForm.addEventListener('submit', handleAjaxFormSubmit);
                    }
                })
                .catch(function (error) {
                    offcanvasBody.innerHTML =
                        '<div class="alert alert-danger">حدث خطأ أثناء تحميل البيانات.</div>';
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
                    } else if (response.status === 403) {
                        alert('لا يمكنك تغيير دورك بنفسك');
                        submitBtn.innerHTML = originalBtnText;
                        submitBtn.disabled = false;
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

        // DataTable
        if (typeof jQuery !== 'undefined' && jQuery.fn.DataTable) {
            jQuery('#users-table').DataTable({
                dom: 'rt',
                pageLength: -1,
                language: {
                    search: "بحث:",
                    emptyTable: "لا توجد بيانات",
                    zeroRecords: "لا توجد نتائج",
                },
                ordering: true,
                responsive: true
            });
        }
    })();
</script>
@endpush