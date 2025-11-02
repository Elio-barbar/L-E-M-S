<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Candidate extends Model
{
    use HasFactory, LogsActivity;
    
    protected $table = 'candidate';
    protected $primaryKey = 'candidate_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'candidate_id','national_id','full_name_ar','full_name_en','dob','gender','religion_community',
        'bio','photo_url','occupation','education','contact_email','phone','website','status'
    ];

    public function lists()
    {
        return $this->belongsToMany(ListEntity::class, 'list_candidate', 'candidate_id', 'list_id');
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['full_name_en', 'status', 'contact_email', 'phone', 'religion_community'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
