<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

function dataDaftar(array $ubah = []): array
{
    return array_merge([
        'name' => 'Rina Andriani',
        'email' => 'rina@example.com',
        'phone' => '0812-3456-7890',
        'password' => 'rahasia123',
    ], $ubah);
}

test('halaman masuk dan daftar bisa dibuka tamu', function () {
    $this->get(route('login'))->assertOk()->assertSee('Masuk ke LaporHutan');
    $this->get(route('register'))->assertOk()->assertSee('Buat Akun');
});

test('pengguna yang sudah login dikembalikan ke beranda', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('login'))
        ->assertRedirect(route('home'));
});

test('daftar membuat akun, menyimpan nomor HP yang dirapikan, lalu langsung login', function () {
    $this->post(route('register'), dataDaftar(['email' => 'Rina@Example.com']))
        ->assertRedirect(route('home'));

    $user = User::sole();
    expect($user->email)->toBe('rina@example.com')
        ->and($user->phone)->toBe('081234567890')
        ->and(Hash::check('rahasia123', $user->password))->toBeTrue();

    $this->assertAuthenticatedAs($user);
});

test('nomor HP +62 diubah ke format 08', function () {
    $this->post(route('register'), dataDaftar(['phone' => '+62 812 3456 7890']));

    expect(User::sole()->phone)->toBe('081234567890');
});

test('daftar ditolak kalau data tidak valid', function () {
    User::factory()->create(['email' => 'rina@example.com']);

    $this->post(route('register'), dataDaftar(['name' => '', 'phone' => '12345', 'password' => 'pendek']))
        ->assertSessionHasErrors(['name', 'email', 'phone', 'password']);

    $this->assertGuest();
});

test('masuk dengan data benar', function () {
    $user = User::factory()->create(['email' => 'rina@example.com']);

    $this->post(route('login'), ['email' => 'RINA@example.com', 'password' => 'password'])
        ->assertRedirect(route('home'));

    $this->assertAuthenticatedAs($user);
});

test('masuk dengan kata sandi salah ditolak', function () {
    User::factory()->create(['email' => 'rina@example.com']);

    $this->post(route('login'), ['email' => 'rina@example.com', 'password' => 'salah-total'])
        ->assertSessionHasErrors(['email' => 'Email atau kata sandi salah.']);

    $this->assertGuest();
});

test('setelah masuk, kembali ke form laporan yang tadi dibuka', function () {
    $user = User::factory()->create(['email' => 'rina@example.com']);

    $this->get(route('laporan.create'))->assertRedirect(route('login'));

    $this->post(route('login'), ['email' => 'rina@example.com', 'password' => 'password'])
        ->assertRedirect(route('laporan.create'));
});

test('percobaan masuk dibatasi', function () {
    User::factory()->create(['email' => 'rina@example.com']);

    foreach (range(1, 6) as $_) {
        $this->post(route('login'), ['email' => 'rina@example.com', 'password' => 'salah']);
    }

    $this->post(route('login'), ['email' => 'rina@example.com', 'password' => 'salah'])
        ->assertStatus(429);
});

test('keluar mengakhiri sesi', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('logout'))
        ->assertRedirect(route('home'));

    $this->assertGuest();
});
