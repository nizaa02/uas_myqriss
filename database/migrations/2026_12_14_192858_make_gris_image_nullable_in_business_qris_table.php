<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('business_qris', function (Blueprint $table) {
            $table->string('gris_image')->nullable()->change();
        });
    }

    public function down(): void
    {
        // Tidak mengembalikan gris_image menjadi wajib diisi,
        // karena bisa menyebabkan data yang sudah ada bermasalah.
    }
};