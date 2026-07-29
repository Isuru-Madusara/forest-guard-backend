<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('replantation_records', function (Blueprint $table) {
            $table->string('species_name')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('replantation_records', function (Blueprint $table) {
            $table->dropColumn('species_name');
        });
    }
};