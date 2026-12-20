<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * One row of course_student: a student in a course, with the chosen group and the grades.
 */
class Enrollment extends Pivot
{
    public const MIDTERM_MAX = 40;
    public const FINAL_MAX = 60;

    protected $table = 'course_student';

    public $incrementing = true;

    protected $casts = [
        'midterm' => 'float',
        'final'   => 'float',
    ];

    /** Midterm + final, or null until both grades are entered. */
    public function total(): ?float
    {
        if ($this->midterm === null || $this->final === null) {
            return null;
        }

        return $this->midterm + $this->final;
    }
}
