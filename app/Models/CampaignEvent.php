<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CampaignEvent extends Model
{
    use HasFactory;

    protected $table = 'campaign_event';
    protected $primaryKey = 'event_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'event_id','election_id','subject_type','subject_id','name','start_ts','end_ts','venue'
    ];
}
