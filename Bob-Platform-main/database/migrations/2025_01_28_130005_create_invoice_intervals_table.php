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
        Schema::create('invoice_intervals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('beach_id');
            $table->integer('interval_days');
            $table->date('next_invoice_date')->nullable(); 
            $table->date('last_invoice_generated_at')->nullable();
            $table->foreign('beach_id')->references('id')->on('beaches')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoice_intervals');
    }
};
