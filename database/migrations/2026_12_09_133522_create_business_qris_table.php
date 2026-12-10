<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('business_qris', function (Blueprint $table) {
            $table->id();

            $table->foreignId('business_id')
            ->constrained()
            ->cascadeOnDelete();

            $table->string('qris_name');
            $table->string('qris_image');
            $table->string('provider')->nullable();
            $table->string('merchant_id')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->unique('business_id');
        });
    }
    
    public function down(): void
    {
        Schema::dropIfExists('business_qris');
    }
};
