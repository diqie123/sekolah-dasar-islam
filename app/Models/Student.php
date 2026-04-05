<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    /** @use HasFactory<\Database\Factories\StudentFactory> */
    use HasFactory;

    use SoftDeletes;

    protected $fillable = [
        'full_name',
        'nis',
        'gender',
        'birth_date',
        'grade',
        'is_active',
        'photo',
        'parent_name',
        'parent_phone',
        'address',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'is_active' => 'boolean',
    ];
}
