<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Survey extends Model
{
    use HasFactory;

    protected $table = 'survey';
    protected $primaryKey = 'survey_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'survey_id',
        'election_id',
        'title',
        'org',
        'methodology',
        'sample_size',
        'field_start',
        'field_end',
        'margin_error',
        'url'
    ];

    protected $casts = [
        'field_start' => 'date',
        'field_end' => 'date',
        'margin_error' => 'decimal:2',
        'sample_size' => 'integer'
    ];

    public function election()
    {
        return $this->belongsTo(Election::class, 'election_id', 'election_id');
    }

    public function results()
    {
        return $this->hasMany(SurveyResult::class, 'survey_id', 'survey_id');
    }
}
