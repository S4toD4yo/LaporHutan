<?php

namespace App\Http\Requests;

use App\Enums\ReportCategory;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLaporanRequest extends FormRequest
{
    /** Route-nya sudah di balik middleware auth. */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Foto dikecilkan dulu di browser (maks 1600px, JPEG), jadi 2 MB per foto sudah lega.
     * Batas ini juga sama dengan upload_max_filesize bawaan PHP.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'photos' => ['required', 'array', 'min:1', 'max:5'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'category' => ['required', Rule::enum(ReportCategory::class)],
            // Lokasi tidak wajib, tapi kalau diisi harus berpasangan.
            'latitude' => ['nullable', 'required_with:longitude', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'required_with:latitude', 'numeric', 'between:-180,180'],
            'title' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'min:20', 'max:500'],
            'agreement' => ['accepted'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'photos.required' => 'Tambahkan minimal 1 foto kejadian.',
            'photos.max' => 'Maksimal 5 foto.',
            'photos.*.image' => 'File harus berupa foto.',
            'photos.*.mimes' => 'Foto harus berformat JPG atau PNG.',
            'photos.*.max' => 'Ukuran foto maksimal 2 MB.',
            'photos.*.uploaded' => 'Foto gagal diunggah. Coba foto lain.',
            'category.required' => 'Pilih jenis masalah.',
            'category.enum' => 'Jenis masalah tidak dikenal.',
            'latitude.required_with' => 'Titik lokasi tidak lengkap. Geser peta lagi atau hapus lokasi.',
            'longitude.required_with' => 'Titik lokasi tidak lengkap. Geser peta lagi atau hapus lokasi.',
            'title.required' => 'Judul laporan wajib diisi.',
            'title.max' => 'Judul maksimal 150 karakter.',
            'description.required' => 'Deskripsi kejadian wajib diisi.',
            'description.min' => 'Deskripsi minimal 20 karakter.',
            'description.max' => 'Deskripsi maksimal 500 karakter.',
            'agreement.accepted' => 'Centang pernyataan bahwa laporan ini benar.',
        ];
    }
}
