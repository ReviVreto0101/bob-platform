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
        Schema::create('manual_beaches', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('beach_id');
            $table->string('zone');
            $table->integer('columns');
            $table->integer('umbrellas_per_row');

            $table->foreign('beach_id')->references('id')->on('beaches')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manual_beaches');
    }
};
