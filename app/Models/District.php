<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class District extends Model
{
    use HasFactory;
    protected $table = 'district';
    protected $primaryKey = 'district_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['district_id','gov_id','code','name_ar','name_en'];

    public function governorate()
    {
        return $this->belongsTo(Governorate::class, 'gov_id', 'gov_id');
    }
}
