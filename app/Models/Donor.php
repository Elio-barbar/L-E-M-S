<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donor extends Model
{
    use HasFactory;

    protected $table = 'donor';
    protected $primaryKey = 'donor_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'donor_id','type','name','nat_id_or_regno','country','phone','email'
    ];

    public function donations()
    {
        return $this->hasMany(Donation::class, 'donor_id');
    }
}
