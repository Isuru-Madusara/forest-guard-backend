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
        Schema::create('replantation_records', function (Blueprint $table) {
            $table->id('replantation_id');
            $table->unsignedBigInteger('request_id');
            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('forest_area_id');
            $table->integer('trees_planted');
            $table->date('planting_date');
            $table->string('species_planted', 200)->nullable();
            $table->enum('status', ['in_progress', 'completed', 'failed'])->default('in_progress');
            $table->unsignedBigInteger('verified_by')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();

            $table->foreign('request_id')->references('request_id')->on('cutting_requests')->onDelete('cascade');
            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
            $table->foreign('forest_area_id')->references('area_id')->on('forest_areas')->onDelete('cascade');
            $table->foreign('verified_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('replantation_records');
    }
};
