<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('business_qris')
            ->whereNull('public_token')
            ->orWhere('public_token', '')
            ->get()
            ->each(function ($qris) {
                DB::table('business_qris')
                    ->where('id', $qris->id)
                    ->update([
                        'public_token' => (string) Str::uuid(),
                    ]);
            });
    }

    public function down(): void
    {
        // Token yang sudah dibuat tidak perlu dihapus.
    }
};