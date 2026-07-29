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
        Schema::create('forest_areas', function (Blueprint $table) {
            $table->id('area_id');
            $table->string('area_name', 200);
            $table->string('district', 100)->nullable();
            $table->string('province', 100)->nullable();
            $table->decimal('total_hectares', 10, 2)->nullable();
            $table->json('coordinates')->nullable();
            $table->enum('status', ['active', 'restricted', 'protected'])->default('active');
            $table->unsignedBigInteger('assigned_officer_id')->nullable();
            $table->timestamps();

            $table->foreign('assigned_officer_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('forest_areas');
    }
};
