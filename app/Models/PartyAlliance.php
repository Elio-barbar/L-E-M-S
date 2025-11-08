<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartyAlliance extends Model
{
    protected $table = 'party_alliance';
    protected $primaryKey = 'party_alliance_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['party_alliance_id','alliance_id','party_id','role','start_on','end_on'];

    public function alliance()
    {
        return $this->belongsTo(Alliance::class, 'alliance_id', 'alliance_id');
    }

    public function party()
    {
        return $this->belongsTo(Party::class, 'party_id', 'party_id');
    }
}
