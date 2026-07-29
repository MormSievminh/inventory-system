<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ModelProduct extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'models';

    protected $fillable = [
        'name',
        'description',
        'active',
    ];
}