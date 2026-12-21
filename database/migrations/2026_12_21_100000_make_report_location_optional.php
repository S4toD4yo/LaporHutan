<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Lokasi kejadian tidak wajib. Kalau pelapor tidak memasang pin,
 * kelima kolom lokasi kosong semua (tidak pernah sebagian).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->text('address')->nullable()->change();
            $table->string('city', 100)->nullable()->change();
            $table->string('province', 100)->nullable()->change();
            $table->decimal('latitude', 10, 7)->nullable()->change();
            $table->decimal('longitude', 10, 7)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->text('address')->nullable(false)->change();
            $table->string('city', 100)->nullable(false)->change();
            $table->string('province', 100)->nullable(false)->change();
            $table->decimal('latitude', 10, 7)->nullable(false)->change();
            $table->decimal('longitude', 10, 7)->nullable(false)->change();
        });
    }
};
