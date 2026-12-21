<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

/**
 * Membuat (atau memperbarui) akun admin dari .env:
 *   ADMIN_NAME, ADMIN_EMAIL, ADMIN_PASSWORD
 * Kata sandi sengaja tidak ditulis di kode supaya tidak ikut ter-commit.
 *
 * Jalankan: php artisan db:seed --class=AdminSeeder
 */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('services.admin.email');
        $password = config('services.admin.password');

        if (! $email || ! $password) {
            throw new RuntimeException('Isi ADMIN_EMAIL dan ADMIN_PASSWORD di .env dulu.');
        }

        $admin = User::firstOrNew(['email' => $email]);
        $admin->name = config('services.admin.name') ?: 'Admin LaporHutan';
        $admin->password = $password; // di-hash otomatis oleh cast "hashed"
        $admin->is_admin = true;
        $admin->save();

        $this->command?->info("Akun admin siap: {$email}");
    }
}
