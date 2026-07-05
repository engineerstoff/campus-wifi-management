<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RadiusAccount extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'username', 'student_id', 'staff_id', 'password',
        'plan_id', 'nas_id', 'department_id', 'user_group_id',
        'first_name', 'last_name', 'email', 'phone', 'address',
        'account_type', 'status', 'balance', 'credit_limit',
        'expires_at', 'last_login', 'last_logout',
        'total_data_used', 'total_time_used',
        'is_online', 'ip_address', 'mac_address',
        'batch_year', 'program', 'room_number', 'building',
        'id_card_number', 'date_of_birth', 'gender',
        'emergency_contact', 'notes', 'registration_details',
    ];

    protected $casts = [
        'is_online' => 'boolean',
        'expires_at' => 'datetime',
        'last_login' => 'datetime',
        'last_logout' => 'datetime',
        'balance' => 'decimal:2',
        'credit_limit' => 'decimal:2',
        'date_of_birth' => 'date',
    ];

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    public function nas()
    {
        return $this->belongsTo(Nas::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function userGroup()
    {
        return $this->belongsTo(UserGroup::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function receipts()
    {
        return $this->hasMany(Receipt::class);
    }

    public function devices()
    {
        return $this->hasMany(UserDevice::class);
    }

    public function bandwidthTrackings()
    {
        return $this->hasMany(BandwidthTracking::class);
    }

    public function radAcct()
    {
        return $this->hasMany(RadAcct::class, 'username', 'username');
    }

    public function radChecks()
    {
        return $this->hasMany(RadCheck::class, 'username', 'username');
    }

    public function getFullNameAttribute()
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }

    public function getIdentifierAttribute()
    {
        return $this->student_id ?? $this->staff_id ?? $this->username;
    }

    public function getDataUsedFormattedAttribute()
    {
        $bytes = $this->total_data_used;
        if ($bytes >= 1073741824) {
            return round($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return round($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return round($bytes / 1024, 2) . ' KB';
        }
        return $bytes . ' B';
    }

    public function scopeStudents($query)
    {
        return $query->where('account_type', 'student');
    }

    public function scopeStaff($query)
    {
        return $query->where('account_type', 'staff');
    }
}
