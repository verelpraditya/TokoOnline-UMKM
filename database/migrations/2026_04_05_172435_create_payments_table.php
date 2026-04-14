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
            $table->foreignId('order_id')->constrained()->restrictOnDelete();
            $table->string('payment_code', 30)->unique();
            $table->string('method', 30);
            $table->string('provider', 30);
            $table->string('status', 20)->default('unpaid');
            $table->unsignedBigInteger('amount');
            $table->string('provider_reference', 100)->nullable()->unique();
            $table->string('provider_invoice_id', 100)->nullable()->unique();
            $table->longText('provider_qr_string')->nullable();
            $table->string('payment_url')->nullable();
            $table->dateTime('expired_at')->nullable();
            $table->dateTime('paid_at')->nullable();
            $table->dateTime('failed_at')->nullable();
            $table->foreignId('cash_received_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index('order_id');
            $table->index(['order_id', 'status']);
            $table->index(['method', 'status']);
            $table->index(['status', 'expired_at']);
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
