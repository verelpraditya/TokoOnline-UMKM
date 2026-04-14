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
            $table->string('order_code', 30)->unique();
            $table->char('access_token', 64)->unique();
            $table->string('customer_name', 100);
            $table->string('customer_phone', 25)->index();
            $table->text('customer_note')->nullable();
            $table->string('fulfillment_method', 20)->default('pickup');
            $table->string('payment_method', 30);
            $table->string('payment_status', 20)->default('unpaid');
            $table->string('status', 30)->default('placed');
            $table->unsignedBigInteger('subtotal_amount');
            $table->unsignedBigInteger('discount_amount')->default(0);
            $table->unsignedBigInteger('delivery_fee_amount')->default(0);
            $table->unsignedBigInteger('total_amount');
            $table->dateTime('placed_at');
            $table->dateTime('paid_at')->nullable();
            $table->dateTime('processing_at')->nullable();
            $table->dateTime('ready_at')->nullable();
            $table->dateTime('out_for_delivery_at')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->dateTime('cancelled_at')->nullable();
            $table->dateTime('expired_at')->nullable();
            $table->text('cancel_reason')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index(['payment_status', 'created_at']);
            $table->index(['payment_method', 'payment_status']);
            $table->index(['fulfillment_method', 'status']);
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
