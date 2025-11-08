<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Election extends Model
{
    use HasFactory, LogsActivity;

    protected $table = 'election';
    protected $primaryKey = 'election_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'election_id', 'code', 'name', 'type', 'decree_no', 'announcement_date', 'election_date', 'start_time', 'end_time', 'status', 'law_version', 'notes'
    ];

    protected $casts = [
        'election_date' => 'date',
        'announcement_date' => 'date',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'type', 'election_date', 'status', 'decree_no'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
