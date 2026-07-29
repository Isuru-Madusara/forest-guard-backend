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
        Schema::table('companies', function (Blueprint $table) {
            $table->json('coordinates')->nullable();
        });

        Schema::table('forest_areas', function (Blueprint $table) {
            $table->unsignedBigInteger('assigned_company_id')->nullable();
            $table->foreign('assigned_company_id')->references('id')->on('companies')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn('coordinates');
        });

        Schema::table('forest_areas', function (Blueprint $table) {
            $table->dropForeign(['assigned_company_id']);
            $table->dropColumn('assigned_company_id');
        });
    }
};
