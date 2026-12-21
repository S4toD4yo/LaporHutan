<?php

namespace App\Models;

use App\Enums\ReportCategory;
use App\Enums\ReportStatus;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;

#[Fillable(['category', 'title', 'description', 'address', 'city', 'province', 'latitude', 'longitude'])]
class Report extends Model
{
    protected static function booted(): void
    {
        // Kode laporan: LH-ddmmyy-nnn, nomor urut per hari. Contoh: LH-131026-001.
        static::creating(function (Report $report) {
            if ($report->code) {
                return;
            }

            $prefix = 'LH-'.($report->created_at ?? now())->format('dmy').'-';
            $count = static::where('code', 'like', $prefix.'%')->count();
            $report->code = $prefix.str_pad((string) ($count + 1), 3, '0', STR_PAD_LEFT);
        });
    }

    protected function casts(): array
    {
        return [
            'category' => ReportCategory::class,
            'status' => ReportStatus::class,
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    /** URL laporan memakai kode, bukan id: /laporan/LH-131026-001 */
    public function getRouteKeyName(): string
    {
        return 'code';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(ReportPhoto::class)->orderBy('id');
    }

    /** Foto pertama, dipakai sebagai thumbnail di kartu laporan. */
    public function thumbnail(): HasOne
    {
        return $this->hasOne(ReportPhoto::class)->oldestOfMany('id');
    }

    public function updates(): HasMany
    {
        return $this->hasMany(ReportUpdate::class)->orderBy('created_at');
    }

    /**
     * Ubah status (oleh admin) dan catat di riwayat "Perkembangan Laporan".
     * Kalau status dimundurkan, catatan tahap sesudahnya dihapus supaya timeline tetap urut;
     * keluar dari Hoax menghapus catatan Hoax.
     */
    public function changeStatus(ReportStatus $status, ?string $note = null): void
    {
        DB::transaction(function () use ($status, $note) {
            $dibuang = $status === ReportStatus::Hoax
                ? [ReportStatus::Hoax->value]
                : collect(ReportStatus::cases())
                    ->filter(fn (ReportStatus $s) => $s->step() === null || $s->step() >= $status->step())
                    ->map->value
                    ->all();
            ReportUpdate::where('report_id', $this->id)->whereIn('status', $dibuang)->delete();

            // status sengaja tidak fillable (tidak boleh diisi dari form laporan), jadi pakai forceFill.
            $this->forceFill(['status' => $status])->save();

            // "Menunggu Verifikasi" tidak punya catatan: waktunya = waktu laporan dikirim.
            if ($status !== ReportStatus::Verifying) {
                $this->updates()->create(['status' => $status, 'note' => $note]);
            }
        });

        $this->unsetRelation('updates');
    }

    /** Format waktu di UI: "13 Okt 2026, 16:15 WIB". */
    public static function formatTime(CarbonInterface $time, string $separator = ', '): string
    {
        $local = $time->copy()->timezone('Asia/Jakarta');

        return $local->translatedFormat('j M Y').$separator.$local->format('H:i').' WIB';
    }

    /**
     * Tahapan "Perkembangan Laporan".
     * state: done (hijau), current (oranye, tahap terakhir yang dicapai), pending (belum), danger (hoax).
     *
     * @return list<array{title: string, time: ?string, note: string, state: string}>
     */
    public function timeline(): array
    {
        $updates = $this->updates->keyBy(fn (ReportUpdate $u) => $u->status->value);
        $time = fn (?ReportUpdate $u) => $u ? static::formatTime($u->created_at, ' ・ ') : null;

        $sent = [
            'title' => 'Laporan Dikirim',
            'time' => static::formatTime($this->created_at, ' ・ '),
            'note' => 'Laporan diterima sistem LaporHutan',
        ];

        if ($this->status === ReportStatus::Hoax) {
            $hoax = $updates->get(ReportStatus::Hoax->value);

            return [
                $sent + ['state' => 'done'],
                ['title' => 'Ditandai Hoax', 'time' => $time($hoax), 'note' => $hoax?->note ?? 'Laporan tidak dapat dipastikan kebenarannya', 'state' => 'danger'],
            ];
        }

        $steps = [$sent];
        foreach ([
            [ReportStatus::Verified, 'Diverifikasi Petugas', 'Menunggu verifikasi petugas'],
            [ReportStatus::Handled, 'Sedang Ditangani', 'Menunggu petugas menuju lokasi'],
            [ReportStatus::Finished, 'Selesai', 'Menunggu laporan hasil penanganan'],
        ] as [$status, $title, $waiting]) {
            $update = $updates->get($status->value);
            $steps[] = ['title' => $title, 'time' => $time($update), 'note' => $update?->note ?? $waiting];
        }

        $reached = 0;
        foreach ($steps as $i => $step) {
            if ($step['time'] !== null) {
                $reached = $i;
            }
        }
        $finished = $this->status === ReportStatus::Finished;

        foreach ($steps as $i => &$step) {
            $step['state'] = match (true) {
                $i < $reached, $i === $reached && $finished => 'done',
                $i === $reached => 'current',
                default => 'pending',
            };
        }
        unset($step);

        return $steps;
    }
}
