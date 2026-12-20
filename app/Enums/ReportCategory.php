<?php

namespace App\Enums;

/**
 * Jenis masalah yang bisa dilaporkan. Urutan case = urutan tampil di UI.
 * Warna tiap kategori ada di CSS (class .category-{value}).
 */
enum ReportCategory: string
{
    case Fire = 'fire';
    case Smoke = 'smoke';
    case Lumber = 'lumber';
    case Hunting = 'hunting';
    case Littering = 'littering';

    public function label(): string
    {
        return match ($this) {
            self::Fire => 'Kebakaran Hutan',
            self::Smoke => 'Asap & Titik Panas',
            self::Lumber => 'Penebangan Liar',
            self::Hunting => 'Perburuan Satwa',
            self::Littering => 'Pencemaran Limbah',
        };
    }

    /** Nama ikon Phosphor (tanpa prefix "ph-"). */
    public function icon(): string
    {
        return match ($this) {
            self::Fire => 'fire',
            self::Smoke => 'cloud',
            self::Lumber => 'axe',
            self::Hunting => 'paw-print',
            self::Littering => 'trash-simple',
        };
    }
}
