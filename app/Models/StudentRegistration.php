<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudentRegistration extends Model
{
    /** @use HasFactory<\Database\Factories\StudentRegistrationFactory> */
    use HasFactory;

    use SoftDeletes;

    protected $fillable = [
        'student_full_name',
        'student_nick_name',
        'birth_place',
        'birth_date',
        'gender',
        'address',
        'parent_name',
        'parent_email',
        'phone',
        'target_grade',
        'message',
        'status',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];
}
