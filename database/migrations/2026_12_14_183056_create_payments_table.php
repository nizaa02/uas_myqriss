<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('business_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('business_qris_id')
                ->nullable()
                ->constrained('business_qris')
                ->nullOnDelete();

            $table->string('payment_code')->unique();

            $table->string('provider')->default('simulation');

            $table->string('provider_reference')->nullable()->unique();

            $table->decimal('amount', 15, 2);

            $table->string('currency', 3)->default('IDR');

            $table->string('status')->default('pending');

            $table->string('payment_method')->default('QRIS');

            $table->timestamp('paid_at')->nullable();

            $table->timestamp('expires_at')->nullable();

            $table->json('metadata')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
