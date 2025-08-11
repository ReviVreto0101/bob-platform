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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('beach_id');
            $table->string('invoice_number');
            $table->string('reservation_count')->nullable();
            $table->bigInteger('total_price');
            $table->bigInteger('commission_rate')->nullable();
            $table->bigInteger('commission_price')->nullable();
            $table->enum('status', ['pending', 'paid', 'canceled'])->default('pending'); 
            $table->foreign('beach_id')->references('id')->on('beaches')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
