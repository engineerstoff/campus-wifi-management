<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserDevice extends Model
{
    use HasFactory;

    protected $fillable = [
        'radius_account_id', 'mac_address', 'device_name',
        'device_type', 'os', 'status', 'approved_at',
        'approved_by', 'notes',
    ];

    protected $casts = ['approved_at' => 'datetime'];

    public function radiusAccount()
    {
        return $this->belongsTo(RadiusAccount::class);
    }
}
