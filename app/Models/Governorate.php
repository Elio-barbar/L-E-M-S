<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Governorate extends Model
{
    use HasFactory;
    protected $table = 'governorate';
    protected $primaryKey = 'gov_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['gov_id','code','name_ar','name_en'];
}
