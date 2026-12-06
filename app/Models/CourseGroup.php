<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseGroup extends Model
{
    public const DAYS = ['Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday'];

    protected $fillable = ['course_id', 'name', 'days', 'start_time', 'end_time'];

    protected $casts = [
        'days' => 'array',   // e.g. ["Sunday", "Tuesday"]
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Two groups conflict when they share at least one day and their times overlap.
     * Example: Sun+Tue 08:00-10:00 and Tue 09:00-11:00 conflict (Tuesday),
     *          Sun+Tue 08:00-10:00 and Mon 08:00-10:00 do not.
     */
    public function conflictsWith(CourseGroup $other): bool
    {
        return count($this->sharedDays($other)) > 0
            && $this->start() < $other->end()
            && $this->end() > $other->start();
    }

    /** Days the two groups have in common. */
    public function sharedDays(CourseGroup $other): array
    {
        return array_values(array_intersect($this->sortedDays(), $other->sortedDays()));
    }

    /** Days in week order (Saturday ... Thursday). */
    public function sortedDays(): array
    {
        return array_values(array_intersect(self::DAYS, $this->days ?? []));
    }

    public function daysText(): string
    {
        return implode(', ', $this->sortedDays());
    }

    public function start(): string
    {
        return substr($this->start_time, 0, 5);
    }

    public function end(): string
    {
        return substr($this->end_time, 0, 5);
    }

    public function label(): string
    {
        return "Group {$this->name} - {$this->daysText()} {$this->start()}-{$this->end()}";
    }
}
