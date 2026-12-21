<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Sengaja tanpa laporan contoh: laporan dibuat sendiri lewat aplikasi.
     * Hanya satu akun untuk mencoba masuk: test@example.com / password.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Akun admin dari .env (ADMIN_EMAIL / ADMIN_PASSWORD), kalau sudah diisi.
        if (config('services.admin.email') && config('services.admin.password')) {
            $this->call(AdminSeeder::class);
        }
    }
}
