<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Migration terpisah (bukan mengubah create_users_table) karena tabel users
     * sudah ada di database anggota kelompok lain.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Nullable supaya akun lama tetap valid; di form daftar tetap wajib.
            $table->string('phone', 20)->nullable()->after('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('phone');
        });
    }
};
