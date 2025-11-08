<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DelegateAccreditation extends Model
{
    use HasFactory;

    protected $table = 'delegate_accreditation';
    protected $primaryKey = 'acc_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'acc_id',
        'election_id',
        'list_id',
        'issuing_auth',
        'badge_no',
        'valid_from',
        'valid_to',
    ];

    public function election()
    {
        return $this->belongsTo(Election::class, 'election_id', 'election_id');
    }

    public function list()
    {
        return $this->belongsTo(ListEntity::class, 'list_id', 'list_id');
    }
}
