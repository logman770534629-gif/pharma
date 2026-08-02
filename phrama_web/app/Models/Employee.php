<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $table = 'employees';

    protected $fillable = [
        'pharmacy_id',
        'name',
        'qualification',
        'phone',
    ];

    public function pharmacy()
    {
        return $this->belongsTo(Pharmacy::class);
    }
}