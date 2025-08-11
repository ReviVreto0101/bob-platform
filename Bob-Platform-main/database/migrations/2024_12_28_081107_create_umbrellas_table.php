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
        Schema::create('umbrellas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('beach_id');
            $table->string('unique_number');
            $table->bigInteger('price');
            $table->integer('beds')->default(2);
            $table->unsignedBigInteger('service_id')->nullable();
            $table->unsignedBigInteger('zone_id');
            $table->integer('row'); 
            $table->integer('column'); 
            $table->string('status')->default('available'); 

            $table->timestamps();
            $table->softDeletes(); 
            $table->foreign('beach_id')->references('id')->on('beaches')->onDelete('cascade');
            $table->foreign('service_id')->references('id')->on('services')->onDelete('set null');
            $table->foreign('zone_id')->references('id')->on('zones')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('umbrellas');
    }
};
