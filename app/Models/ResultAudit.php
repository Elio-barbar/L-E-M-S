<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResultAudit extends Model
{
    use HasFactory, HasUuids;

    public $timestamps = false;

    protected $fillable = [
        'election_id',
        'electoral_zone_id',
        'audited_by',
        'audit_status',
        'findings',
        'discrepancies',
        'audit_started_at',
        'audit_completed_at',
    ];

    protected $casts = [
        'discrepancies' => 'array',
        'audit_started_at' => 'datetime',
        'audit_completed_at' => 'datetime',
    ];

    public function election(): BelongsTo
    {
        return $this->belongsTo(Election::class);
    }

    public function electoralZone(): BelongsTo
    {
        return $this->belongsTo(ElectoralZone::class);
    }

    public function auditedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'audited_by');
    }
}
