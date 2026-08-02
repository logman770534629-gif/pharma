<style>
    .pharmacy-create-sheet {
        --material-body-bg: var(--vz-body-bg);
        --material-surface: var(--vz-secondary-bg);
        --material-surface-strong: var(--vz-tertiary-bg);
        --material-surface-soft: rgba(var(--vz-primary-rgb), 0.06);
        --material-surface-elevated: rgba(var(--vz-body-bg-rgb), 0.84);
        --material-stroke: var(--vz-border-color);
        --material-stroke-strong: rgba(var(--vz-primary-rgb), 0.22);
        --material-text: var(--vz-body-color);
        --material-heading: var(--vz-heading-color);
        --material-muted: var(--vz-secondary-color);
        --material-primary: var(--vz-primary);
        --material-primary-strong: var(--vz-primary-text-emphasis);
        --material-primary-soft: rgba(var(--vz-primary-rgb), 0.16);
        --material-warning-soft: rgba(var(--vz-warning-rgb), 0.16);
        --material-shadow: 0 18px 45px rgba(56, 65, 74, 0.12);
        --material-shadow-soft: 0 10px 24px rgba(56, 65, 74, 0.12);
        --material-primary-shadow: 0 14px 28px rgba(var(--vz-primary-rgb), 0.24);
        color: var(--material-text);
        direction: rtl;
    }

    [data-bs-theme="dark"] .pharmacy-create-sheet {
        --material-surface: #23272d;
        --material-surface-strong: #2a2f36;
        --material-surface-soft: rgba(var(--vz-primary-rgb), 0.12);
        --material-surface-elevated: rgba(35, 39, 45, 0.92);
        --material-stroke: #353b43;
        --material-stroke-strong: rgba(var(--vz-primary-rgb), 0.34);
        --material-primary-soft: rgba(var(--vz-primary-rgb), 0.22);
        --material-warning-soft: rgba(var(--vz-warning-rgb), 0.18);
        --material-shadow: 0 20px 44px rgba(0, 0, 0, 0.26);
        --material-shadow-soft: 0 12px 26px rgba(0, 0, 0, 0.22);
        --material-primary-shadow: 0 16px 30px rgba(0, 0, 0, 0.28);
    }

    .pharmacy-create-sheet .material-shell {
        background:
            radial-gradient(circle at top right, rgba(var(--vz-primary-rgb), 0.18), transparent 32%),
            radial-gradient(circle at bottom left, rgba(var(--vz-warning-rgb), 0.18), transparent 30%),
            linear-gradient(180deg, var(--material-surface-elevated) 0%, var(--material-body-bg) 100%);
        border: 1px solid var(--material-stroke-strong);
        border-radius: 32px;
        padding: 1.25rem;
        box-shadow: var(--material-shadow);
    }

    .pharmacy-create-sheet .material-intro {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1.25rem;
    }

    .pharmacy-create-sheet .material-kicker {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        background: var(--material-primary-soft);
        color: var(--material-primary-strong);
        border-radius: 999px;
        padding: 0.45rem 0.85rem;
        font-size: 0.84rem;
        font-weight: 700;
        margin-bottom: 0.8rem;
    }

    .pharmacy-create-sheet .material-title {
        margin: 0;
        font-size: 1.35rem;
        font-weight: 800;
        color: var(--material-heading);
    }

    .pharmacy-create-sheet .material-subtitle {
        margin: 0.45rem 0 0;
        color: var(--material-muted);
        line-height: 1.7;
        font-size: 0.95rem;
    }

    .pharmacy-create-sheet .material-badge {
        flex-shrink: 0;
        align-self: center;
        background: var(--material-surface-elevated);
        border: 1px solid var(--material-stroke-strong);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08);
        border-radius: 24px;
        padding: 0.9rem 1rem;
        min-width: 118px;
        text-align: center;
    }

    .pharmacy-create-sheet .material-badge strong {
        display: block;
        font-size: 1.25rem;
        color: var(--material-primary-strong);
        line-height: 1;
    }

    .pharmacy-create-sheet .material-badge span {
        display: block;
        margin-top: 0.4rem;
        color: var(--material-muted);
        font-size: 0.8rem;
    }

    .pharmacy-create-sheet .material-section {
        background: var(--material-surface-elevated);
        border: 1px solid var(--material-stroke-strong);
        border-radius: 28px;
        padding: 1.2rem;
        margin-bottom: 1rem;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.05);
    }

    .pharmacy-create-sheet .material-section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 1rem;
    }

    .pharmacy-create-sheet .material-section-title {
        margin: 0;
        font-size: 1rem;
        font-weight: 800;
        color: var(--material-heading);
    }

    .pharmacy-create-sheet .material-section-note {
        margin: 0.35rem 0 0;
        color: var(--material-muted);
        font-size: 0.85rem;
    }

    .pharmacy-create-sheet .material-chip {
        background: var(--material-surface-soft);
        color: var(--material-primary-strong);
        border: 1px solid var(--material-stroke);
        border-radius: 999px;
        padding: 0.35rem 0.8rem;
        font-size: 0.78rem;
        font-weight: 700;
    }

    .pharmacy-create-sheet .material-field {
        display: flex;
        flex-direction: column;
        gap: 0.45rem;
    }

    .pharmacy-create-sheet .material-field .form-label {
        margin-bottom: 0;
        color: var(--material-heading);
        font-weight: 700;
        font-size: 0.92rem;
    }

    .pharmacy-create-sheet .material-field .form-control,
    .pharmacy-create-sheet .material-field .form-select,
    .pharmacy-create-sheet .material-file-input {
        min-height: 3.5rem;
        border-radius: 22px;
        border: 1px solid var(--material-stroke);
        background: var(--material-surface);
        color: var(--material-text);
        padding: 0.95rem 1rem;
        box-shadow: none;
        transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
    }

    .pharmacy-create-sheet .select2-container {
        width: 100% !important;
    }

    .pharmacy-create-sheet .select2-container--bootstrap-5 .select2-selection {
        min-height: 3.5rem;
        border-radius: 22px;
        border: 1px solid var(--material-stroke);
        background: var(--material-surface);
        color: var(--material-text);
        padding: 0.5rem 1rem;
        box-shadow: none;
        transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
    }

    .pharmacy-create-sheet .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
        color: var(--material-text);
        line-height: 2.2rem;
        padding-right: 0;
        padding-left: 1.5rem;
        text-align: right;
    }

    .pharmacy-create-sheet .select2-container--bootstrap-5 .select2-selection--single .select2-selection__placeholder {
        color: rgba(var(--vz-body-color-rgb), 0.58);
    }

    .pharmacy-create-sheet .select2-container--bootstrap-5 .select2-selection--single .select2-selection__arrow {
        left: 1rem;
        right: auto;
        height: 100%;
    }

    .pharmacy-create-sheet .select2-container--bootstrap-5.select2-container--focus .select2-selection,
    .pharmacy-create-sheet .select2-container--bootstrap-5.select2-container--open .select2-selection {
        border-color: rgba(var(--vz-primary-rgb), 0.75);
        box-shadow: 0 0 0 0.34rem rgba(var(--vz-primary-rgb), 0.16);
        transform: translateY(-1px);
    }

    .select2-container--bootstrap-5 .select2-dropdown.material-select-dropdown {
        overflow: hidden;
        border-radius: 22px;
        border: 1px solid var(--material-stroke-strong);
        background: var(--material-surface-elevated);
        box-shadow: var(--material-shadow);
    }

    .select2-container--bootstrap-5 .material-select-dropdown .select2-search {
        padding: 0.85rem 0.85rem 0.4rem;
        background: transparent;
    }

    .select2-container--bootstrap-5 .material-select-dropdown .select2-search__field {
        min-height: 2.8rem;
        border-radius: 16px;
        border: 1px solid var(--material-stroke);
        background: var(--material-surface);
        color: var(--material-text);
        padding: 0.6rem 0.9rem;
    }

    .select2-container--bootstrap-5 .material-select-dropdown .select2-results__options {
        padding: 0.3rem;
    }

    .select2-container--bootstrap-5 .material-select-dropdown .select2-results__option {
        border-radius: 14px;
        color: var(--material-text);
        padding: 0.7rem 0.85rem;
        margin-bottom: 0.2rem;
        text-align: right;
    }

    .select2-container--bootstrap-5 .material-select-dropdown .select2-results__option--selected {
        background: var(--material-surface-soft);
        color: var(--material-primary-strong);
    }

    .select2-container--bootstrap-5 .material-select-dropdown .select2-results__option--highlighted.select2-results__option--selectable {
        background: var(--material-primary-soft) !important;
        color: var(--material-primary-strong) !important;
    }

    .pharmacy-create-sheet .material-field .form-select option {
        color: var(--material-text);
        background: var(--material-surface);
    }

    .pharmacy-create-sheet .material-field textarea.form-control {
        min-height: 7.5rem;
        resize: vertical;
    }

    .pharmacy-create-sheet .material-field .form-control::placeholder {
        color: rgba(var(--vz-body-color-rgb), 0.58);
    }

    .pharmacy-create-sheet .material-field .form-control:focus,
    .pharmacy-create-sheet .material-field .form-select:focus,
    .pharmacy-create-sheet .material-file-input:focus {
        border-color: rgba(var(--vz-primary-rgb), 0.75);
        box-shadow: 0 0 0 0.34rem rgba(var(--vz-primary-rgb), 0.16);
        transform: translateY(-1px);
    }

    .pharmacy-create-sheet .material-helper {
        margin: 0;
        color: var(--material-muted);
        font-size: 0.78rem;
    }

    .pharmacy-create-sheet .material-actions {
        display: flex;
        justify-content: flex-end;
        gap: 0.75rem;
        margin-top: 1.35rem;
    }

    .pharmacy-create-sheet .material-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.55rem;
        min-height: 3.15rem;
        border: 0;
        border-radius: 999px;
        padding: 0.8rem 1.4rem;
        font-weight: 800;
        letter-spacing: 0.01em;
        transition: transform 0.18s ease, box-shadow 0.18s ease, background-color 0.18s ease;
    }

    .pharmacy-create-sheet .material-btn:hover {
        transform: translateY(-1px);
    }

    .pharmacy-create-sheet .material-btn:focus {
        box-shadow: 0 0 0 0.3rem rgba(var(--vz-primary-rgb), 0.18);
    }

    .pharmacy-create-sheet .material-btn-primary {
        background: linear-gradient(135deg, var(--material-primary) 0%, rgba(var(--vz-primary-rgb), 0.88) 100%);
        color: #fff;
        box-shadow: var(--material-primary-shadow);
    }

    .pharmacy-create-sheet .material-btn-primary:hover,
    .pharmacy-create-sheet .material-btn-primary:active {
        background: linear-gradient(135deg, var(--material-primary-strong) 0%, var(--material-primary) 100%);
        color: #fff;
    }

    .pharmacy-create-sheet .material-btn-tonal {
        background: var(--material-primary-soft);
        color: var(--material-primary-strong);
    }

    .pharmacy-create-sheet .material-btn-tonal:hover,
    .pharmacy-create-sheet .material-btn-tonal:active {
        background: rgba(var(--vz-primary-rgb), 0.22);
        color: var(--material-primary-strong);
    }

    .pharmacy-create-sheet .material-upload-card {
        background: linear-gradient(180deg, var(--material-primary-soft) 0%, var(--material-surface-elevated) 100%);
    }

    .pharmacy-create-sheet .material-upload-row {
        display: flex;
        gap: 0.75rem;
        align-items: stretch;
    }

    .pharmacy-create-sheet .material-upload-row .material-file-input {
        flex: 1;
    }

    .pharmacy-create-sheet .form-errors .alert {
        border-radius: 22px;
        border: 0;
        box-shadow: var(--material-shadow-soft);
    }

    @media (max-width: 767.98px) {
        .pharmacy-create-sheet .material-shell {
            border-radius: 24px;
            padding: 1rem;
        }

        .pharmacy-create-sheet .material-intro,
        .pharmacy-create-sheet .material-section-header,
        .pharmacy-create-sheet .material-upload-row,
        .pharmacy-create-sheet .material-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .pharmacy-create-sheet .material-badge {
            width: 100%;
        }

        .pharmacy-create-sheet .material-actions .material-btn {
            width: 100%;
        }
    }
</style>

<div class="pharmacy-create-sheet">
    <div class="material-shell">
        <div class="material-intro">
            <div>
                <span class="material-kicker">
                    <i class="ri-heart-pulse-line"></i>
                    نموذج حديث لإضافة صيدلية
                </span>
                <h2 class="material-title">إنشاء سجل صيدلية جديد</h2>
                <p class="material-subtitle">
                    أدخل بيانات المنشأة والمالك والترخيص داخل نموذج أوضح وأهدأ بصريًا، مع أزرار وحقول أقرب لأسلوب Material You.
                </p>
            </div>
            <div class="material-badge">
                <strong>01</strong>
                <span>إنشاء السجل</span>
            </div>
        </div>

        <form class="ajax-form" id="pharmacyForm" action="{{ route('pharmacies.store') }}" method="POST">
            @csrf

            <div class="material-section">
                <div class="material-section-header">
                    <div>
                        <h6 class="material-section-title">بيانات المنشأة والمالك</h6>
                        <p class="material-section-note">المعلومات الأساسية التي تميّز الصيدلية وصاحبها.</p>
                    </div>
                    <span class="material-chip">المرحلة الأولى</span>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="material-field">
                            <label class="form-label">اسم الصيدلية/المخزن <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="pharmacy_name" placeholder="مثال: صيدلية الشفاء" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="material-field">
                            <label class="form-label">العنوان <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="address" placeholder="المدينة - الشارع" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="material-field">
                            <label class="form-label">المديرية</label>
                            <select class="form-select material-select" name="district_id" data-placeholder="-- اختر المديرية --">
                                <option value="" selected>-- اختر المديرية --</option>
                                @foreach ($districts ?? [] as $district)
                                <option value="{{ $district->id }}">{{ $district->name }}</option>
                                @endforeach
                            </select>
                            <p class="material-helper">اختياري، لكنه يساعد في تنظيم السجل والبحث لاحقًا.</p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="material-field">
                            <label class="form-label">اسم المالك <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="owner_name" placeholder="الاسم الرباعي" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="material-field">
                            <label class="form-label">رقم هاتف المالك <span class="text-danger">*</span></label>
                            <input type="tel" class="form-control" name="owner_phone" placeholder="77xxxxxxx" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="material-field">
                            <label class="form-label">المؤهل العلمي للمالك <span class="text-danger">*</span></label>
                            <select class="form-select material-select" name="owner_qualification" data-placeholder="اختر المؤهل..." required>
                                <option value="" selected disabled>اختر المؤهل...</option>
                                <option value="بكالوريوس">بكالوريوس صيدلة</option>
                                <option value="دبلوم">دبلوم صيدلة</option>
                                <option value="فني">فني صيدلة</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="material-field">
                            <label class="form-label">حالة مزاولة المالك <span class="text-danger">*</span></label>
                            <select class="form-select material-select" name="practice_status" data-placeholder="اختر..." required>
                                <option value="" selected disabled>اختر...</option>
                                <option value="exist">نعم، يوجد لديه</option>
                                <option value="none">لا يوجد</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="material-section">
                <div class="material-section-header">
                    <div>
                        <h6 class="material-section-title">بيانات الترخيص</h6>
                        <p class="material-section-note">معلومات الحالة القانونية والتواريخ المرتبطة بالترخيص.</p>
                    </div>
                    <span class="material-chip">المرحلة الثانية</span>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="material-field">
                            <label class="form-label">حالة الترخيص <span class="text-danger">*</span></label>
                            <select class="form-select material-select" name="license_status" data-placeholder="الحالة الحالية" required>
                                <option value="" selected disabled>الحالة الحالية</option>
                                <option value="active">مرخص (ساري)</option>
                                <option value="pending">قيد المعاملة</option>
                                <option value="new">جديد</option>
                                <option value="expired">منتهي</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="material-field">
                            <label class="form-label">رقم الترخيص</label>
                            <input type="text" class="form-control" name="license_number" placeholder="مثال: 12345">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="material-field">
                            <label class="form-label">تاريخ الإصدار</label>
                            <input type="date" class="form-control" name="issue_date">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="material-field">
                            <label class="form-label">تاريخ الانتهاء</label>
                            <input type="date" class="form-control" name="expiry_date">
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="material-field">
                            <label class="form-label">ملاحظات إضافية</label>
                            <textarea class="form-control" rows="3" name="notes" placeholder="أضف أي ملاحظات..."></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="material-actions">
                <button type="button" class="btn material-btn material-btn-tonal" data-bs-dismiss="offcanvas">
                    <i class="ri-close-line"></i>
                    إلغاء
                </button>
                <button type="submit" class="btn material-btn material-btn-primary">
                    <i class="ri-save-3-line"></i>
                    حفظ البيانات
                </button>
            </div>
        </form>

        <div class="material-section material-upload-card mt-3 mb-0">
            <div class="material-section-header">
                <div>
                    <h6 class="material-section-title">
                        <i class="ri-file-excel-2-line me-1"></i>
                        استيراد جماعي عبر Excel
                    </h6>
                    <p class="material-section-note">لرفع عدة صيدليات دفعة واحدة من ملف Excel أو CSV.</p>
                </div>
                <span class="material-chip">استيراد</span>
            </div>

            <form action="{{ route('pharmacies.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="material-upload-row">
                    <input class="form-control material-file-input" type="file" name="file" accept=".xlsx,.xls,.csv" required>
                    <button class="btn material-btn material-btn-primary" type="submit">
                        <i class="ri-upload-2-line"></i>
                        رفع الملف
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    (function () {
        if (typeof jQuery === 'undefined' || !jQuery.fn.select2) {
            return;
        }

        var $sheet = jQuery('.pharmacy-create-sheet');
        var $offcanvasBody = jQuery('#dynamicOffcanvasBody');

        $sheet.find('.material-select').each(function () {
            var $select = jQuery(this);

            if ($select.hasClass('select2-hidden-accessible')) {
                $select.select2('destroy');
            }

            $select.select2({
                theme: 'bootstrap-5',
                dir: 'rtl',
                width: '100%',
                dropdownParent: $offcanvasBody.length ? $offcanvasBody : $sheet,
                placeholder: $select.data('placeholder') || '',
                minimumResultsForSearch: 6,
                allowClear: !$select.prop('required'),
                dropdownCssClass: 'material-select-dropdown'
            });
        });
    })();
</script>
