<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'type', 'price', 'speed_up', 'speed_down',
        'data_limit', 'time_limit', 'validity_days', 'is_active', 'description',
    ];

    protected $casts = ['is_active' => 'boolean', 'price' => 'decimal:2'];

    public function radiusAccounts()
    {
        return $this->hasMany(RadiusAccount::class);
    }

    public function vouchers()
    {
        return $this->hasMany(Voucher::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }
}
