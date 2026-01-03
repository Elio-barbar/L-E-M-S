<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class DelegateCheckin extends Model
{
    use HasFactory;

    protected $table = 'delegate_checkins';
    protected $primaryKey = 'checkin_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'checkin_id',
        'user_id',
        'station_id',
        'checkin_time',
        'location_lat',
        'location_long',
    ];

    protected $casts = [
        'checkin_time' => 'datetime',
        'location_lat' => 'decimal:8',
        'location_long' => 'decimal:8',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->checkin_id)) {
                $model->checkin_id = (string) Str::uuid();
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function station()
    {
        return $this->belongsTo(PollingStation::class, 'station_id', 'station_id');
    }
}
