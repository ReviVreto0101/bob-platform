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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('status');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('reservation_id');
            $table->boolean('cash_on_delivery')->default(false);
            $table->boolean('bank_transfer')->default(false);
            $table->string('payment_id')->nullable();
            $table->string('customer_id')->nullable();
            $table->decimal('amount', 10, 2);
            $table->string('currency', 10);
            $table->text('description')->nullable();
            $table->string('invoice_id')->nullable();
            $table->text('failure_message')->nullable();
            $table->string('refund_id')->nullable();
            $table->string('card_last_four', 4)->nullable();
            $table->string('card_brand')->nullable();
            $table->string('ip_address')->nullable();
            $table->timestamps();

            $table->foreign('reservation_id')->references('id')->on('reservations')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
