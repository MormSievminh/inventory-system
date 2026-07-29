<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BaseUnit extends Model
{
    use HasFactory;

    protected $fillable = [
        'unit_id',
        'name',
        'code',
        'description',
        'active',
    ];

    // Relationship ទៅកាន់ Model Unit
    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }
}