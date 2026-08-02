<form class="ajax-form" action="{{ route('users.updateRole', $user->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-4">
        <div class="d-flex align-items-center gap-3 mb-3 p-3 bg-light rounded">
            <div class="avatar-sm flex-shrink-0">
                <div class="avatar-title rounded-circle bg-primary-subtle text-primary fs-18">
                    {{ mb_substr($user->name, 0, 1) }}
                </div>
            </div>
            <div>
                <h6 class="mb-0">{{ $user->name }}</h6>
                <small class="text-muted">{{ $user->email }}</small>
            </div>
        </div>
    </div>

    <div class="mb-4">
        <label class="form-label fw-semibold">الدور الحالي</label>
        <div>
            @if($user->roles->isEmpty())
            <span class="badge bg-secondary-subtle text-secondary fs-12">بدون دور</span>
            @else
            @foreach($user->roles as $role)
            @if($role->name === 'super-admin')
            <span class="badge bg-danger-subtle text-danger fs-12"><i class="ri-shield-star-line me-1"></i>مدير
                عام</span>
            @elseif($role->name === 'pharmacist')
            <span class="badge bg-info-subtle text-info fs-12"><i class="ri-capsule-line me-1"></i>صيدلي</span>
            @else
            <span class="badge bg-warning-subtle text-warning fs-12">{{ $role->name }}</span>
            @endif
            @endforeach
            @endif
        </div>
    </div>

    <div class="mb-4">
        <label for="role" class="form-label fw-semibold">تعيين دور جديد</label>
        <select name="role" id="role" class="form-select">
            <option value="">بدون دور (لا صلاحيات)</option>
            @foreach($roles as $role)
            <option value="{{ $role->name }}" {{ $user->hasRole($role->name) ? 'selected' : '' }}>
                @if($role->name === 'super-admin')
                🛡️ مدير عام — جميع الصلاحيات
                @elseif($role->name === 'pharmacist')
                💊 صيدلي — عرض وإضافة وتعديل
                @else
                {{ $role->name }}
                @endif
            </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3 p-3 border rounded bg-light">
        <label class="form-label fw-semibold mb-2">صلاحيات كل دور:</label>
        <div class="row g-2">
            <div class="col-12">
                <div class="border rounded p-2 mb-2">
                    <span class="badge bg-danger-subtle text-danger mb-1">🛡️ مدير عام</span>
                    <div class="text-muted small">عرض ✓ | إضافة ✓ | تعديل ✓ | حذف ✓ | استيراد ✓ | إدارة المستخدمين ✓
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="border rounded p-2 mb-2">
                    <span class="badge bg-info-subtle text-info mb-1">💊 صيدلي</span>
                    <div class="text-muted small">عرض ✓ | إضافة ✓ | تعديل ✓ | حذف ✗ | استيراد ✗ | إدارة المستخدمين ✗
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="border rounded p-2">
                    <span class="badge bg-secondary-subtle text-secondary mb-1">بدون دور</span>
                    <div class="text-muted small">عرض ✗ | إضافة ✗ | تعديل ✗ | حذف ✗ | استيراد ✗ | إدارة المستخدمين ✗
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($user->id === auth()->id())
    <div class="alert alert-warning">
        <i class="ri-error-warning-line me-1"></i> لا يمكنك تغيير دورك بنفسك
    </div>
    @else
    <button type="submit" class="btn btn-primary w-100">
        <i class="ri-save-line me-1"></i> حفظ التغييرات
    </button>
    @endif
</form>