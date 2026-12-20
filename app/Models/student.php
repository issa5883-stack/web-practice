<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = ['student_id', 'name', 'email', 'college','image'];

    public function courses()
    {
        return $this->belongsToMany(Course::class)->using(Enrollment::class)->withPivot('course_group_id', 'midterm', 'final')->withTimestamps();
    }
}
