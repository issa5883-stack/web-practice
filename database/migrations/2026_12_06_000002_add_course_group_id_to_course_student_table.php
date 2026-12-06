<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Store which group the student chose for each enrolled course.
     */
    public function up(): void
    {
        Schema::table('course_student', function (Blueprint $table) {
            $table->foreignId('course_group_id')->nullable()->constrained('course_groups')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('course_student', function (Blueprint $table) {
            $table->dropConstrainedForeignId('course_group_id');
        });
    }
};
