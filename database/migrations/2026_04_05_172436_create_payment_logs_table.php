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
        Schema::create('payment_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')->constrained()->restrictOnDelete();
            $table->string('event_type', 50);
            $table->string('direction', 20);
            $table->string('provider_reference', 100)->nullable();
            $table->string('provider_event_id', 100)->nullable();
            $table->unsignedSmallInteger('http_status')->nullable();
            $table->boolean('signature_valid')->nullable();
            $table->longText('payload')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index('payment_id');
            $table->index(['payment_id', 'created_at']);
            $table->index('provider_reference');
            $table->index('provider_event_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_logs');
    }
};
