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
        Schema::create('seed_collections', function (Blueprint $table) {
            $table->id('seed_id');
            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('forest_area_id');
            $table->date('collection_date');
            $table->string('species_name', 200)->nullable();
            $table->decimal('quantity_kg', 10, 2)->nullable();
            $table->string('collected_by', 150)->nullable();
            $table->unsignedBigInteger('recorded_by')->nullable();
            $table->timestamps();

            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
            $table->foreign('forest_area_id')->references('area_id')->on('forest_areas')->onDelete('cascade');
            $table->foreign('recorded_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seed_collections');
    }
};
