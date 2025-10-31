<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PollingStation extends Model
{
    use HasFactory;
    protected $table = 'polling_station';
    protected $primaryKey = 'station_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['station_id','center_id','code','station_no','capacity','accessibility'];

    public function center()
    {
        return $this->belongsTo(PollingCenter::class, 'center_id', 'center_id');
    }
}
