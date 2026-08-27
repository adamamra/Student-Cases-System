<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Role extends Model
{
    protected $fillable = [
        'name',
        'display_name',
        'description'
    ];

    /**
     * The users that belong to the role.
     */
    public function users()
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    /**
     * Check if the role has a specific name
     */
    public function hasRole($roleName)
    {
        return $this->name === $roleName;
    }

    /**
     * Get role by name
     */
    public static function getByName($name)
    {
        return self::where('name', $name)->first();
    }
}
