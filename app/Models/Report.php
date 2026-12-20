<?php

namespace App\Models;

use App\Enums\ReportCategory;
use App\Enums\ReportStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['category', 'title', 'description', 'address', 'city', 'province', 'latitude', 'longitude'])]
class Report extends Model
{
    protected function casts(): array
    {
        return [
            'category' => ReportCategory::class,
            'status' => ReportStatus::class,
            'latitude' => 'float',
            'longitude' => 'float',
        ];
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
}
