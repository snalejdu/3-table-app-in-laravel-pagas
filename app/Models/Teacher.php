<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'lname',
        'fname',
        'subject',
    ];


    public function activities()
    {
        return $this->hasMany(Activity::class);
    }


    public function studentActivities()
    {
        return $this->hasMany(StudentActivity::class);
    }
}
