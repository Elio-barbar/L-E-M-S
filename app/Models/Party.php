<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Party extends Model
{
    use HasFactory;

    protected $table = 'party';
    protected $primaryKey = 'party_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['party_id', 'name', 'acronym', 'registration_no', 'founded_on', 'hq_address', 'website'];
}
