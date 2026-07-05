<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'code', 'type', 'description', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function radiusAccounts()
    {
        return $this->hasMany(RadiusAccount::class);
    }
}
