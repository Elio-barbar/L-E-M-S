<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PollingCenter extends Model
{
    use HasFactory;
    protected $table = 'polling_center';
    protected $primaryKey = 'center_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['center_id','code','name','address','district_id','governorate_id'];
}
