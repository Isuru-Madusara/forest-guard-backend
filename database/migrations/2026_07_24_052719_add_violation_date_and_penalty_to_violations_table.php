<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('violations', function (Blueprint $table) {
            $table->date('violation_date')->nullable()->after('description');
            $table->decimal('penalty_amount', 12, 2)->nullable()->after('violation_date');
        });

        Schema::table('violations', function (Blueprint $table) {
            $table->unsignedBigInteger('forest_area_id')->nullable()->change();
            $table->string('status')->default('reported')->change();
        });
    }

    public function down(): void
    {
        Schema::table('violations', function (Blueprint $table) {
            $table->dropColumn(['violation_date', 'penalty_amount']);
        });
    }
};