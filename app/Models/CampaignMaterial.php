<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CampaignMaterial extends Model
{
    use HasFactory;

    protected $table = 'campaign_material';
    protected $primaryKey = 'material_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'material_id','election_id','subject_type','subject_id','type','url_or_hash','approved','approval_ts','takedown_ts'
    ];
}
