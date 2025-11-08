<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    use HasFactory;

    protected $table = 'tags';
    protected $primaryKey = 'tag_id';
    public $incrementing = true; // Auto-increment
    public $timestamps = false;

    protected $fillable = [
        'tag_name'
    ];

    // Many-to-many relationship with MediaReport
    public function mediaReports()
    {
        return $this->belongsToMany(
            MediaReport::class,
            'media_tag',
            'tag_id',
            'media_id',
            'tag_id',
            'media_id'
        );
    }
}
