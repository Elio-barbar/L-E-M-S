<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class City extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'city';

    protected $fillable = [
        'name_en',
        'name_ar',
        'name_fr',
        'district_id',
        'population',
        'area_km2',
    ];

    protected $casts = [
        'area_km2' => 'decimal:2',
    ];

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }
}
