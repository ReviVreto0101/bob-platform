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
        Schema::create('reservation_umbrella', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('beach_id');
            $table->unsignedBigInteger('reservation_id');
            $table->unsignedBigInteger('umbrella_id');
            $table->string('umbrella_number'); 
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->bigInteger('price');
            $table->string('status')->default('Pending');
            $table->foreign('beach_id')->references('id')->on('beaches')->onDelete('cascade');
            $table->foreign('reservation_id')->references('id')->on('reservations')->onDelete('cascade');
            $table->foreign('umbrella_id')->references('id')->on('umbrellas')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservation_umbrella');
    }
};
