<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentActivity extends Model
{
    use HasFactory;

    protected $fillable = [
        'teacher_id',
        'student_id',
        'description',
    ];

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }


    public function student()
    {
        return $this->belongsTo(Student::class, 'stud_id');
    }
}
