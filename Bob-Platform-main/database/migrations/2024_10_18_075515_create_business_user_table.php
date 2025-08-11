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
        Schema::create('business_users', function (Blueprint $table) {
            $table->id();
            
            $table->unsignedBigInteger('beach_id')->nullable();
            $table->unsignedBigInteger('business_id');
            $table->unsignedInteger('user_id');
            $table->string('image')->nullable(); 
            $table->string('role')->nullable();
            $table->string('position')->nullable();
            $table->text('permissions')->nullable();
            $table->timestamps();

            $table->foreign('beach_id')
                    ->references('id')
                    ->on('beaches')
                    ->onDelete('set null');
                    $table->foreign('business_id')
                    ->references('id')
                    ->on('businesses')
                    ->onDelete('cascade');
                    $table->foreign('user_id')
                    ->references('id')
                    ->on('users')
                    ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('business_user');
    }
};

