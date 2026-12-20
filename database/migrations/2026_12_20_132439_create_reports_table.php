<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique(); // LH-ddmmyy-nnn, dibuat otomatis di model
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('category', 20);   // App\Enums\ReportCategory
            $table->string('title', 150);
            $table->text('description');      // 20 - 500 karakter, divalidasi di form
            $table->text('address');          // alamat lengkap hasil reverse geocoding
            $table->string('city', 100);      // ditampilkan di kartu: "Palangka Raya, Kalimantan Tengah"
            $table->string('province', 100);
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->string('status', 20)->default('verifying')->index(); // App\Enums\ReportStatus
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
