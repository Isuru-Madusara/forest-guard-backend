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
        Schema::create('timber_sales', function (Blueprint $table) {
            $table->id('sale_id');
            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('request_id')->nullable();
            $table->string('buyer_name', 200)->nullable();
            $table->string('buyer_contact', 100)->nullable();
            $table->decimal('quantity_cubic_m', 10, 2)->nullable();
            $table->string('species_name', 200)->nullable();
            $table->decimal('unit_price', 10, 2)->nullable();
            $table->decimal('total_amount', 12, 2)->nullable();
            $table->date('sale_date');
            $table->string('invoice_number', 100)->unique()->nullable();
            $table->timestamps();

            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
            $table->foreign('request_id')->references('request_id')->on('cutting_requests')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('timber_sales');
    }
};
