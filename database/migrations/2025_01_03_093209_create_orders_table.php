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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->string('plan');
            $table->string('period');
            $table->decimal('amount', 10, 2);
            $table->decimal('amount_in_paise', 10, 2);
            $table->string('currency', 3);
            $table->string('razorpay_order_id')->nullable();
            $table->dateTime('razorpay_order_created_at')->nullable();
            $table->string('razorpay_payment_id')->nullable();
            $table->dateTime('razorpay_payment_created_at')->nullable();
            $table->string('status')->default('Initiated');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
