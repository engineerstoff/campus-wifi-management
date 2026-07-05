<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nas extends Model
{
    use HasFactory;

    protected $fillable = [
        'nasname', 'shortname', 'type', 'secret', 'api_port',
        'api_username', 'api_password', 'community', 'description',
        'building', 'floor', 'server', 'client_ip', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function radiusAccounts()
    {
        return $this->hasMany(RadiusAccount::class);
    }
}
