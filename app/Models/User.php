<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Role;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'id_number',
        'phone',
        'email',
        'branch_name',
        'password',
        'is_approved',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function getIdNumberAttribute($value)
    {
        return $value;
    }

    /**
     * The roles that belong to the user.
     */
    public function roles()
    {
        return $this->belongsToMany(Role::class)->withTimestamps();
    }

    /**
     * Assign a role to the user.
     */
    public function assignRole($role)
    {
        if (is_string($role)) {
            $role = Role::where('name', $role)->firstOrFail();
        }
        $this->roles()->syncWithoutDetaching($role);
        return $this;
    }

    /**
     * Remove a role from the user.
     */
    public function removeRole($role)
    {
        if (is_string($role)) {
            $role = Role::where('name', $role)->firstOrFail();
        }
        $this->roles()->detach($role);
        return $this;
    }

    /**
     * Check if the user has a specific role.
     */
    public function hasRole($roleName)
    {
        if (is_string($roleName)) {
            return $this->roles->contains('name', $roleName);
        }
        return false;
    }

    /**
     * Check if the user has any of the given roles.
     */
    public function hasAnyRole($roles)
    {
        if (is_array($roles)) {
            return $this->roles->whereIn('name', $roles)->count() > 0;
        }
        return $this->hasRole($roles);
    }

    /**
     * Check if the user is an admin.
     */
    public function isAdmin()
    {
        return $this->hasRole('admin');
    }

    /**
     * Check if the user is a trusted agent.
     */
    public function isTrustedAgent()
    {
        return $this->hasRole('trusted_agent');
    }

    /**
     * Check if the user is an organization staff.
     */
    public function isOrganizationStaff()
    {
        return $this->hasRole('organization_staff');
    }

    /**
     * Check if the user is a delivery agent.
     */
    public function isDeliveryAgent()
    {
        return $this->hasRole('delivery');
    }

    /**
     * Check if the user is a regular customer.
     */
    public function isCustomer()
    {
        return $this->hasRole('customer');
    }

    public function getAuthIdentifierName()
    {
        return 'id_number';
    }

    public function parcels()
    {
        return $this->hasMany(Parcel::class);
    }
}
