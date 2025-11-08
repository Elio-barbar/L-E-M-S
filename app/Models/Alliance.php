<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alliance extends Model
{
    protected $table = 'alliance';
    protected $primaryKey = 'alliance_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['alliance_id','name','description','formed_on','dissolved_on'];

    public function parties()
    {
        return $this->belongsToMany(Party::class, 'party_alliance', 'alliance_id', 'party_id')->withPivot('role','start_on','end_on');
    }
}
