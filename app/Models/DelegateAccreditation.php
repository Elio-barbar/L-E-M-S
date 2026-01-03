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
        'user_id',
        'election_id',
        'list_id',
        'station_id',
        'issuing_auth',
        'badge_no',
        'valid_from',
        'valid_to',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function election()
    {
        return $this->belongsTo(Election::class, 'election_id', 'election_id');
    }

    public function list()
    {
        return $this->belongsTo(ListEntity::class, 'list_id', 'list_id');
    }

    public function station()
    {
        return $this->belongsTo(PollingStation::class, 'station_id', 'station_id');
    }
}
