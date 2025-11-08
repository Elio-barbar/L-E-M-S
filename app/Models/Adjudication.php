<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Adjudication extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'adjudication';
    protected $primaryKey = 'adj_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'adj_id',
        'complaint_id',
        'body',
        'decision',
        'decision_ts',
        'notes',
        'attachments_url'
    ];

    protected $casts = [
        'decision_ts' => 'datetime'
    ];

    public function complaint(): BelongsTo
    {
        return $this->belongsTo(Complaint::class);
    }

    public function adjudicatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'adjudicated_by');
    }
}
