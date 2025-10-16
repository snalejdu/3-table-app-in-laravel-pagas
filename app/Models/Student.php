<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'lname',
        'fname',
    ];


    public function studentActivities()
    {
        return $this->hasMany(StudentActivity::class, 'stud_id');
    }


    public function teachers()
    {
        return $this->belongsToMany(Teacher::class, 'student_activities', 'stud_id', 'teacher_id');
    }
}
