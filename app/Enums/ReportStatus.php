<?php

namespace App\Enums;

/**
 * Alur status laporan: verifying -> verified -> handled -> finished.
 * Laporan palsu ditandai hoax. Warna badge ada di CSS (class .status-{value}).
 */
enum ReportStatus: string
{
    case Verifying = 'verifying';
    case Verified = 'verified';
    case Handled = 'handled';
    case Finished = 'finished';
    case Hoax = 'hoax';

    /** Urutan di alur normal (verifying = 0 ... finished = 3). Hoax di luar alur: null. */
    public function step(): ?int
    {
        return match ($this) {
            self::Verifying => 0,
            self::Verified => 1,
            self::Handled => 2,
            self::Finished => 3,
            self::Hoax => null,
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::Verifying => 'Menunggu Verifikasi',
            self::Verified => 'Diverifikasi',
            self::Handled => 'Ditangani',
            self::Finished => 'Selesai',
            self::Hoax => 'Hoax',
        };
    }
}
