<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * A group can now meet on several days at the same time
     * (e.g. Sunday + Tuesday 08:00-10:00), so "day" becomes a list "days".
     */
    public function up(): void
    {
        Schema::table('course_groups', function (Blueprint $table) {
            $table->json('days')->nullable()->after('name');
        });

        // Move the old single day into the new list: "Sunday" -> ["Sunday"]
        foreach (DB::table('course_groups')->get() as $group) {
            DB::table('course_groups')->where('id', $group->id)->update(['days' => json_encode([$group->day])]);
        }

        Schema::table('course_groups', function (Blueprint $table) {
            $table->dropColumn('day');
        });
    }

    public function down(): void
    {
        Schema::table('course_groups', function (Blueprint $table) {
            $table->string('day')->nullable()->after('name');
        });

        foreach (DB::table('course_groups')->get() as $group) {
            $days = json_decode($group->days, true) ?: [];
            DB::table('course_groups')->where('id', $group->id)->update(['day' => $days[0] ?? null]);
        }

        Schema::table('course_groups', function (Blueprint $table) {
            $table->dropColumn('days');
        });
    }
};
