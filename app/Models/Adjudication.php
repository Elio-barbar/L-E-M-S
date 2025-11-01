<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Adjudication extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'complaint_id',
        'adjudicated_by',
        'decision',
        'reasoning',
        'actions_taken',
        'adjudicated_at',
    ];

    protected $casts = [
        'actions_taken' => 'array',
        'adjudicated_at' => 'datetime',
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
