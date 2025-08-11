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
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('user_id')->nullable();
            $table->unsignedBigInteger('beach_id');
            $table->unsignedBigInteger('invoice_id')->nullable();
            $table->string('reservation_number')->nullable();
            // $table->unsignedInteger('beach_id');
            $table->string('name');
            $table->string('lastname');
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->time('arrive_time')->nullable();
            $table->unsignedBigInteger('service_id')->nullable();
            $table->string('promo_code')->nullable();
            $table->boolean('cash_pay')->default(false);
            $table->boolean('credit_card_pay')->default(false);
            $table->decimal('commission_rate');
            $table->bigInteger('total_price');
            $table->bigInteger('commission_price');
            $table->string('status');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            // $table->unsignedBigInteger('umbrella_id')->nullable();
            // $table->date('start_date')->nullable();
            // $table->date('end_date')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('beach_id')->references('id')->on('beaches')->onDelete('cascade');
            $table->foreign('invoice_id')->references('id')->on('invoices')->onDelete('set null');
            // $table->foreign('beach_id')->references('id')->on('beaches')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
