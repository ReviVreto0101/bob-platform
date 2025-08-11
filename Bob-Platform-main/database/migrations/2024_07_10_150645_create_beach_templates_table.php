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
        Schema::create('beach_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('zones');
            $table->string('image')->nullable();
            $table->json('template_structure'); // Stores the entire layout structure
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('beach_templates');
    }
};
