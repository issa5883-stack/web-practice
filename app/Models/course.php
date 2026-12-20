<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'course_name',
        'course_code',
        'course_description',
        'course_semester',
        'prerequisite',
        'pdf',
    ];

    public function students()
    {
        return $this->belongsToMany(Student::class)->using(Enrollment::class)->withPivot('course_group_id', 'midterm', 'final');
    }

    public function groups()
    {
        return $this->hasMany(CourseGroup::class)->orderBy('name');
    }
}
