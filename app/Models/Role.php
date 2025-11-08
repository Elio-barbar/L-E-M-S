<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    protected $table = 'role';
    protected $primaryKey = 'role_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'role_id',
        'code',
        'name',
        'description'
    ];

    public function roleAssignments()
    {
        return $this->hasMany(RoleAssignment::class, 'role_id', 'role_id');
    }

    public function users()
    {
        return $this->hasManyThrough(
            User::class,
            RoleAssignment::class,
            'role_id', // FK on role_assignment
            'user_id', // FK on user
            'role_id', // Local key on role
            'user_id' // Local key on role_assignment
        );
    }
}
