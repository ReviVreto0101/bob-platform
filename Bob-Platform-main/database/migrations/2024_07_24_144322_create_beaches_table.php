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
        Schema::create('beaches', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('business_id')->nullable();
            $table->string('name');
            $table->string('location');
            $table->string('address');
            $table->text('description');
            $table->enum('type',['sandy','shingle']);
            $table->enum('build_type',['manual','template']);
            $table->unsignedBigInteger('template_id')->nullable(); 
            $table->enum('status',['open','closed']);
            $table->time('open_time')->nullable();
            $table->time('close_time')->nullable();
            $table->integer('umbrella_number')->nullable();
            $table->integer('umbrella_price')->nullable();
            $table->unsignedBigInteger('umbrella_type_id')->nullable();
            $table->string('cover_image')->nullable();
            $table->decimal('latitude',17,14)->nullable();
            $table->decimal('longitude',17,14)->nullable();
            $table->text('map_link')->nullable();
            $table->foreign('business_id')->references('id')->on('businesses')->onDelete('cascade');
            $table->foreign('umbrella_type_id')->references('id')->on('umbrella_types')->onDelete('cascade');
            $table->foreign('template_id')->references('id')->on('beach_templates')->onDelete('set null'); 

            $table->timestamps();
            $table->softDeletes(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('beaches');
    }
};
