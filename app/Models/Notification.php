<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $table = 'notification';
    protected $primaryKey = 'notif_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'notif_id',
        'election_id',
        'audience',
        'channel',
        'subject',
        'body',
        'scheduled_ts',
        'sent_ts',
        'status'
    ];

    protected $casts = [
        'scheduled_ts' => 'datetime',
        'sent_ts' => 'datetime'
    ];

    public function election()
    {
        return $this->belongsTo(Election::class, 'election_id', 'election_id');
    }
}
