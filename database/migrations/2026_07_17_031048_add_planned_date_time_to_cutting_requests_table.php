<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('cutting_requests', function (Blueprint $table) {
            $table->date('planned_date')->nullable()->after('reason');
            $table->time('planned_time')->nullable()->after('planned_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cutting_requests', function (Blueprint $table) {
            $table->dropColumn(['planned_date', 'planned_time']);
        });
    }
};
