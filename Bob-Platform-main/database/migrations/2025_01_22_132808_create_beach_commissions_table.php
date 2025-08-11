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
        Schema::create('beach_commissions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('beach_id');
            $table->decimal('commission');
            $table->foreign('beach_id')->references('id')->on('beaches')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('beach_commissions');
    }
};
