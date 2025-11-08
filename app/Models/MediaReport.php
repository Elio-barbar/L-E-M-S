<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MediaReport extends Model
{
    use HasFactory;

    protected $table = 'media_report';
    protected $primaryKey = 'media_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'media_id',
        'election_id',
        'outlet_name',
        'headline',
        'url',
        'publish_ts',
        'sentiment'
    ];

    protected $casts = [
        'publish_ts' => 'datetime'
    ];

    public function election()
    {
        return $this->belongsTo(Election::class, 'election_id', 'election_id');
    }

    // Many-to-many relationship with tags through media_tag
    public function tags()
    {
        return $this->belongsToMany(
            Tag::class,
            'media_tag',
            'media_id',
            'tag_id',
            'media_id',
            'tag_id'
        );
    }
}
