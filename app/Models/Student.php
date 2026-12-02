<?php

namespace App\Models;

use Database\Factories\StudentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['student_id', 'full_name', 'department', 'grade_level'])]
class Student extends Model
{
    /** @use HasFactory<StudentFactory> */
    use HasFactory;
}
