<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ViolationAudit extends Model
{
    protected $fillable = [
        'violation_id',
        'user_id',
        'action',
        'old_values',
        'new_values',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
    ];

    public function violation()
    {
        return $this->belongsTo(Violation::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}