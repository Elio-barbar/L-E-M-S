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
    public $timestamps = false;

    protected $fillable = [
        'gov_id',
        'code',
        'name_ar',
        'name_en'
    ];

    public function districts()
    {
        return $this->hasMany(District::class, 'gov_id', 'gov_id');
    }
}
