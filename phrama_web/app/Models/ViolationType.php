<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ViolationType extends Model
{
    protected $table = 'violation_types';

    protected $fillable = [
        'name',
    ];

    public function violations()
    {
        return $this->hasMany(Violation::class);
    }
}