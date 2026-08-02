<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pharmacy extends Model
{
    public const LICENSE_STATUS_ACTIVE = 'active';
    public const LICENSE_STATUS_PENDING = 'pending';
    public const LICENSE_STATUS_NEW = 'new';
    public const LICENSE_STATUS_EXPIRED = 'expired';

    public const LICENSE_STATUS_LABELS = [
        self::LICENSE_STATUS_ACTIVE => 'مرخص',
        self::LICENSE_STATUS_PENDING => 'قيد المعاملة',
        self::LICENSE_STATUS_NEW => 'جديد',
        self::LICENSE_STATUS_EXPIRED => 'منتهي',
    ];

    protected $table = 'pharmacies';

    protected $fillable = [
        'name',
        'address',
        'district_id',

        // بيانات المالك
        'owner_name',
        'owner_phone',
        'owner_qualification',
        'practice_status',

        // بيانات الترخيص
        'license_status',
        'license_number',
        'issue_date',
        'expiry_date',

        'notes',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'expiry_date' => 'date',
    ];

    public static function normalizeLicenseStatus(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $normalized = trim(mb_strtolower($value));

        return match ($normalized) {
            'active', 'مرخص' => self::LICENSE_STATUS_ACTIVE,
            'pending', 'قيد المعاملة' => self::LICENSE_STATUS_PENDING,
            'new', 'جديد' => self::LICENSE_STATUS_NEW,
            'expired', 'منتهي', 'غير مرخص' => self::LICENSE_STATUS_EXPIRED,
            default => $value,
        };
    }

    public static function licenseStatusLabel(?string $value): ?string
    {
        $normalized = self::normalizeLicenseStatus($value);

        return self::LICENSE_STATUS_LABELS[$normalized] ?? $value;
    }

    public function setLicenseStatusAttribute(?string $value): void
    {
        $this->attributes['license_status'] = self::normalizeLicenseStatus($value);
    }

    public function getLicenseStatusLabelAttribute(): ?string
    {
        return self::licenseStatusLabel($this->attributes['license_status'] ?? null);
    }

    public function district()
    {
        return $this->belongsTo(District::class);
    }

    public function employees()
    {
        return $this->hasMany(Employee::class);
    }

    public function violations()
    {
        return $this->hasMany(Violation::class);
    }
}
