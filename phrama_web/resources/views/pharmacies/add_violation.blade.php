<form class="ajax-form" action="{{ route('pharmacies.violations.store') }}" method="POST">
    @csrf

    <div class="alert alert-danger border-0 rounded-3 mb-4">
        <h6 class="alert-heading fw-bold mb-1">تسجيل مخالفة جديدة</h6>
        <p class="mb-0 fs-13">يرجى تحري الدقة عند تسجيل المخالفات، حيث سيتم إدراجها ضمن السجل الرقابي للمنشأة.</p>
    </div>

    <div class="row g-3">
        {{-- اختيار الصيدلية --}}
        <div class="col-12">
            <label class="form-label">المنشأة المستهدفة <span class="text-danger">*</span></label>
            <select name="pharmacy_id" id="pharmacy-select" class="form-select" required>
                <option value="" disabled selected>-- اختر المنشأة --</option>
                @foreach (\App\Models\Pharmacy::orderBy('name')->get() as $p)
                <option value="{{ $p->id }}" {{ (isset($pharmacy) && $pharmacy->id == $p->id) ? 'selected' : '' }}>
                    {{ $p->name }}
                </option>
                @endforeach
            </select>
            <div class="form-text mt-1">اختر المنشأة المراد تسجيل المخالفة عليها</div>
        </div>

        <script>
            if (typeof jQuery !== 'undefined' && jQuery.fn.select2) {
                jQuery('#pharmacy-select').select2({
                    theme: 'bootstrap-5',
                    placeholder: '-- ابحث عن المنشأة --',
                    allowClear: true,
                    dir: 'rtl',
                    width: '100%',
                    dropdownParent: jQuery('#dynamicOffcanvasBody')
                });
            }
        </script>

        {{-- نوع المخالفة من قاعدة البيانات --}}
        <div class="col-12">
            <label class="form-label">نوع المخالفة <span class="text-danger">*</span></label>
            <select name="violation_type_id" class="form-select text-danger fw-semibold" required>
                <option value="" disabled selected>-- حدد التصنيف --</option>
                @foreach ($violationTypes ?? [] as $vt)
                <option value="{{ $vt->id }}">{{ $vt->name }}</option>
                @endforeach
            </select>
        </div>

        {{-- درجة الخطورة --}}
        <div class="col-12">
            <label class="form-label">درجة الخطورة <span class="text-danger">*</span></label>
            <div class="d-flex gap-3">
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="severity" value="high" id="sev-high" required>
                    <label class="form-check-label text-danger fw-bold" for="sev-high">
                        🔴 خطيرة
                    </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="severity" value="medium" id="sev-medium" checked>
                    <label class="form-check-label text-warning fw-bold" for="sev-medium">
                        🟡 متوسطة
                    </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="severity" value="low" id="sev-low">
                    <label class="form-check-label text-success fw-bold" for="sev-low">
                        🟢 بسيطة
                    </label>
                </div>
            </div>
        </div>

        {{-- وصف المخالفة --}}
        <div class="col-12">
            <label class="form-label">تفاصيل وملاحظات إضافية</label>
            <textarea name="description" class="form-control" rows="4"
                placeholder="اكتب وصفاً دقيقاً للمخالفة..."></textarea>
        </div>
    </div>

    <div class="d-flex justify-content-end gap-2 mt-4 pt-4 border-top">
        <button type="button" class="btn btn-light" data-bs-dismiss="offcanvas">إلغاء</button>
        <button type="submit" class="btn btn-danger">تأكيد وتسجيل المخالفة</button>
    </div>
</form>