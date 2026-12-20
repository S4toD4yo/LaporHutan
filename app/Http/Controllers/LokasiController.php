<?php

namespace App\Http\Controllers;

use App\Services\Geocoder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LokasiController extends Controller
{
    /** GET /lokasi/alamat?lat=..&lng=.. -> { address, city, province } */
    public function alamat(Request $request, Geocoder $geocoder): JsonResponse
    {
        $data = $request->validate([
            'lat' => ['required', 'numeric', 'between:-90,90'],
            'lng' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $result = $geocoder->reverse((float) $data['lat'], (float) $data['lng']);

        if ($result === null) {
            return response()->json(['message' => 'Alamat untuk titik ini tidak ditemukan. Coba geser pin atau ulangi sebentar lagi.'], 502);
        }

        return response()->json($result);
    }
}
