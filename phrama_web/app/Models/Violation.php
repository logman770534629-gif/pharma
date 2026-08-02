<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Violation extends Model
{
    use SoftDeletes;

    protected $table = 'violations';

    protected $fillable = [
        'violation_number',
        'pharmacy_id',
        'violation_type_id',
        'description',
        'severity',
        'status',
        'action_taken',
        'user_id',
        'closed_at',
        'cancelled_by',
        'cancelled_at',
        'cancellation_reason',
    ];

    protected $casts = [
        'closed_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    protected static function booted()
    {
        static::creating(function ($violation) {
            if (!$violation->violation_number) {
                $year = \Carbon\Carbon::now()->format('Y');

                $lastViolation = self::whereYear('created_at', $year)
                    ->whereNotNull('violation_number')
                    ->orderBy('id', 'desc')
                    ->first();

                $lastNumber = 0;
                if ($lastViolation && preg_match('/VIO-\d{4}-(\d+)/', $lastViolation->violation_number, $matches)) {
                    $lastNumber = (int)$matches[1];
                }

                $violation->violation_number = sprintf("VIO-%s-%04d", $year, $lastNumber + 1);
            }
        });
    }

    public function pharmacy()
    {
        return $this->belongsTo(Pharmacy::class);
    }

    public function type()
    {
        return $this->belongsTo(ViolationType::class , 'violation_type_id');
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    /**
     * المستخدم الذي ألغى المخالفة
     */
    public function cancelledByUser()
    {
        return $this->belongsTo(\App\Models\User::class , 'cancelled_by');
    }

    /**
     * هل المخالفة ملغاة؟
     */
    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    /**
     * اسم الخطورة بالعربي
     */
    public function getSeverityLabelAttribute()
    {
        return match ($this->severity) {
                'high' => 'خطيرة',
                'medium' => 'متوسطة',
                'low' => 'بسيطة',
                default => $this->severity,
            };
    }

    /**
     * اسم الحالة بالعربي
     */
    public function getStatusLabelAttribute()
    {
        return match ($this->status) {
                'pending' => 'بانتظار إجراء',
                'in_progress' => 'جاري التنفيذ',
                'done' => 'مُنفّذة',
                'cancelled' => 'ملغاة',
                default => $this->status,
            };
    }
}