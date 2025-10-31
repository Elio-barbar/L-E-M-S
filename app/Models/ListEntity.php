<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ListEntity extends Model
{
    use HasFactory;
    protected $table = 'list';
    protected $primaryKey = 'list_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['list_id','election_id','zone_id','name','slogan','list_no','party_id','alliance_id','submitting_agent_name','deposit_receipt_no','approved'];

    public function candidates()
    {
        return $this->belongsToMany(Candidate::class, 'list_candidate', 'list_id', 'candidate_id');
    }

    public function party()
    {
        return $this->belongsTo(Party::class, 'party_id', 'party_id');
    }
}
