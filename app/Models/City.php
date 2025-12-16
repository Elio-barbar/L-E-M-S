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
    protected $primaryKey = 'city_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'city_id',
        'district_id',
        'name_ar',
        'name_en',
        'is_capital'
    ];

    protected $casts = [
        'is_capital' => 'boolean'
    ];

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class, 'district_id', 'district_id');
    }

    public function pollingCenters()
    {
        return $this->hasMany(PollingCenter::class, 'city_id', 'city_id');
    }
}
