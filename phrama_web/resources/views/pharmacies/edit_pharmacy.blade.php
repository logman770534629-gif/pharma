<form class="ajax-form" action="{{ route('pharmacies.update', $pharmacy->id) }}" method="POST">
    @csrf
    @method('PUT')

    <h6 class="fs-14 text-primary fw-bold mb-3 border-bottom pb-2">تحديث بيانات المنشأة والمالك</h6>

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">اسما الصيدلية</label>
            <input type="text" class="form-control" name="name" value="{{ $pharmacy->name }}" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">اسم المالك</label>
            <input type="text" class="form-control" name="owner_name" value="{{ $pharmacy->owner_name }}" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">مؤهلات المالك</label>
            <input type="text" class="form-control" name="owner_qualification"
                value="{{ $pharmacy->owner_qualification }}">
        </div>

        <div class="col-md-6">
            <label class="form-label">العنوان</label>
            <input type="text" class="form-control" name="address" value="{{ $pharmacy->address }}" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">رقم هاتف المالك</label>
            <input type="text" class="form-control" name="owner_phone" value="{{ $pharmacy->owner_phone }}" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">المديرية</label>
            <select class="form-select" name="district_id">
                <option value="">-- اختر المديرية --</option>
                @foreach ($districts ?? [] as $district)
                <option value="{{ $district->id }}" {{ (int) $pharmacy->district_id === (int) $district->id ? 'selected' : '' }}>
                    {{ $district->name }}
                </option>
                @endforeach
            </select>
        </div>
    </div>

    <h6 class="fs-14 text-primary fw-bold mt-4 mb-3 border-bottom pb-2">بيانات الترخيص</h6>

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">رقم الترخيص</label>
            <input type="text" class="form-control" name="license_number" value="{{ $pharmacy->license_number }}">
        </div>

        <div class="col-md-6">
            <label class="form-label">حالة الترخيص</label>
            <select class="form-select" name="license_status">
                <option value="active" {{ $pharmacy->license_status == 'active' ? 'selected' : '' }}>مرخص</option>
                <option value="expired" {{ $pharmacy->license_status == 'expired' ? 'selected' : '' }}>غير مرخص
                </option>
                <option value="pending" {{ $pharmacy->license_status == 'pending' ? 'selected' : '' }}>قيد
                    المعاملة</option>
                <option value="new" {{ $pharmacy->license_status == 'new' ? 'selected' : '' }}>جديد</option>
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label">تاريخ الإصدار</label>
            <input type="date" class="form-control" name="issue_date" value="{{ $pharmacy->issue_date }}">
        </div>

        <div class="col-md-6">
            <label class="form-label">تاريخ الانتهاء</label>
            <input type="date" class="form-control" name="expiry_date" value="{{ $pharmacy->expiry_date }}">
        </div>

        <div class="col-12">
            <label class="form-label">ملاحظات إضافية</label>
            <textarea class="form-control" name="notes" rows="3">{{ $pharmacy->notes }}</textarea>
        </div>
    </div>

    <div class="d-flex justify-content-end gap-2 mt-4 pt-4 border-top">
        <button type="button" class="btn btn-light" data-bs-dismiss="offcanvas">إلغاء</button>
        <button type="submit" class="btn btn-primary">تحديث البيانات الآن</button>
    </div>
</form>
