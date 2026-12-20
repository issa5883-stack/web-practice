<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Grades of the student in each enrolled course (null = not graded yet).
     * The total is not stored, it is always midterm + final.
     */
    public function up(): void
    {
        Schema::table('course_student', function (Blueprint $table) {
            $table->decimal('midterm', 5, 2)->nullable();   // out of 40
            $table->decimal('final', 5, 2)->nullable();     // out of 60
        });
    }

    public function down(): void
    {
        Schema::table('course_student', function (Blueprint $table) {
            $table->dropColumn(['midterm', 'final']);
        });
    }
};
