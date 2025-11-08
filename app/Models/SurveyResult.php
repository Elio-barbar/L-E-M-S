<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SurveyResult extends Model
{
    use HasFactory;

    protected $table = 'survey_result';
    protected $primaryKey = 'surv_res_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'surv_res_id',
        'survey_id',
        'zone_id',
        'subject_type',
        'subject_id',
        'metric',
        'value_pct'
    ];

    protected $casts = [
        'value_pct' => 'decimal:2'
    ];

    public function survey()
    {
        return $this->belongsTo(Survey::class, 'survey_id', 'survey_id');
    }

    public function zone()
    {
        return $this->belongsTo(ElectoralZone::class, 'zone_id', 'zone_id');
    }
}
