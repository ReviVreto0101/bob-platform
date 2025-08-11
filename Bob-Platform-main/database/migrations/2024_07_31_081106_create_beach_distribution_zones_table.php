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
        Schema::create('beach_distribution_zones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('beach_id')->nullable()->constrained('beaches')->onDelete('cascade');
            $table->foreignId('manual_beach_id')->nullable()->constrained('manual_beaches')->onDelete('cascade');
            $table->foreignId('beach_template_id')->nullable()->constrained('beach_templates')->onDelete('cascade');
            $table->json('distributed_umbrellas'); // JSON to store the distribution
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('beach_distribution_zones');
    }
};
