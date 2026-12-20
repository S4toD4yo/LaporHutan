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
        // Riwayat perubahan status, ditampilkan di "Perkembangan Laporan".
        // Tahap "Laporan Dikirim" diambil dari reports.created_at, jadi tidak disimpan di sini.
        Schema::create('report_updates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained()->cascadeOnDelete();
            $table->string('status', 20); // App\Enums\ReportStatus
            $table->string('note')->nullable(); // misal "Diverifikasi oleh Damkar Kalimantan"
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('report_updates');
    }
};
