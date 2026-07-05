<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserGroup extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'groupname', 'description', 'concurrent_limit',
        'default_vlan', 'bandwidth_profile', 'session_timeout', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function radiusAccounts()
    {
        return $this->hasMany(RadiusAccount::class);
    }
}
