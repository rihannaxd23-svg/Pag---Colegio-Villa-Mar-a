<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admission extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_full_name',
        'student_birth_date',
        'parent_name',
        'email',
        'phone',
        'level_applying',
        'current_school',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'student_birth_date' => 'date',
        ];
    }
}
