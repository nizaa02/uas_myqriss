<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('business_qris', function (Blueprint $table) {
            if (Schema::hasColumn('business_qris', 'qris_image')) {
                $table->string('qris_image')->nullable()->change();
            }

            if (Schema::hasColumn('business_qris', 'gris_image')) {
                $table->string('gris_image')->nullable()->change();
            }
        });
    }

    public function down(): void
    {
        //
    }
};
