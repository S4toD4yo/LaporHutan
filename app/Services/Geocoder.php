<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

/**
 * Koordinat -> alamat lewat Nominatim (OpenStreetMap).
 *
 * Aturan pemakaian Nominatim: wajib User-Agent yang menyebut aplikasi,
 * maksimal 1 request/detik, dan hasil sebaiknya di-cache.
 * https://operations.osmfoundation.org/policies/nominatim/
 */
class Geocoder
{
    /**
     * @return array{address: string, city: string, province: string}|null null kalau gagal
     */
    public function reverse(float $latitude, float $longitude): ?array
    {
        // Dibulatkan 5 desimal (~1 meter) supaya titik yang sama memakai cache yang sama.
        $key = sprintf('geocode:%.5f,%.5f', $latitude, $longitude);

        $cached = Cache::get($key);
        if ($cached !== null) {
            return $cached;
        }

        $result = $this->fetch($latitude, $longitude);
        if ($result !== null) {
            Cache::put($key, $result, now()->addDays(30));
        }

        return $result;
    }

    private function fetch(float $latitude, float $longitude): ?array
    {
        try {
            $response = Http::withUserAgent(config('services.nominatim.user_agent'))
                ->timeout(8)
                // Satu kali coba ulang: penolakan Nominatim sering cuma sesaat (rate limit / jaringan seluler).
                ->retry(2, 1000, throw: false)
                ->get(config('services.nominatim.url').'/reverse', [
                    'format' => 'jsonv2',
                    'lat' => $latitude,
                    'lon' => $longitude,
                    'zoom' => 18,
                    'addressdetails' => 1,
                    'accept-language' => 'id',
                ]);
        } catch (Throwable $e) {
            Log::warning('Geocoding gagal: '.$e->getMessage());

            return null;
        }

        $data = $response->json();
        if (! $response->successful() || ! is_array($data) || isset($data['error'])) {
            Log::warning('Geocoding ditolak: HTTP '.$response->status().' '.Str::limit($response->body(), 200));

            return null;
        }

        $parts = $data['address'] ?? [];
        $city = $parts['city'] ?? $parts['town'] ?? $parts['county'] ?? $parts['municipality']
            ?? $parts['regency'] ?? $parts['village'] ?? null;
        // Jakarta tidak punya field "state" di Nominatim, hanya kode ISO "ID-JK".
        $province = $parts['state'] ?? $parts['region']
            ?? (($parts['ISO3166-2-lvl4'] ?? null) === 'ID-JK' ? 'DKI Jakarta' : null);

        if ($city === null || $province === null) {
            return null;
        }

        return [
            'address' => Str::of($data['display_name'] ?? '')->replaceEnd(', Indonesia', '')->limit(500, '')->toString(),
            // "Kabupaten Kapuas" -> "Kapuas", "Kota Palangka Raya" -> "Palangka Raya" (seperti di kartu laporan)
            'city' => Str::of($city)->replaceMatches('/^(Kabupaten|Kota)\s+/u', '')->limit(100, '')->toString(),
            'province' => Str::limit($province, 100, ''),
        ];
    }
}
