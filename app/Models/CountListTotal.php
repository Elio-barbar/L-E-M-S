<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CountListTotal extends Model
{
    use HasFactory;

    protected $table = 'count_list_total';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'count_id',
        'list_id',
        'vote_count'
    ];

    protected $casts = [
        'vote_count' => 'integer'
    ];

    public function countRecord()
    {
        return $this->belongsTo(CountRecord::class, 'count_id', 'count_id');
    }

    public function list()
    {
        return $this->belongsTo(ListEntity::class, 'list_id', 'list_id');
    }
}
