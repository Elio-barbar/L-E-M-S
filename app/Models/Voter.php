<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Voter extends Model
{
    use HasFactory, LogsActivity;

    protected $table = 'voter';
    protected $primaryKey = 'voter_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'voter_id', 'national_id', 'full_name_ar', 'full_name_en', 'dob', 'gender', 'religion_community', 'domicile_district_code', 'diaspora_country', 'disability', 'preferred_lang', 'phone'
    ];

    public function voterOpinions()
    {
        return $this->hasMany(VoterOpinion::class, 'voter_id');
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['national_id', 'full_name_en', 'phone', 'domicile_district_code', 'religion_community'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
