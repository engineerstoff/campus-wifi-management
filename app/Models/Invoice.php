<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number', 'radius_account_id', 'plan_id',
        'amount', 'tax', 'total', 'paid_amount', 'status',
        'issue_date', 'due_date', 'paid_at', 'notes',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'due_date' => 'date',
        'paid_at' => 'date',
        'amount' => 'decimal:2',
        'tax' => 'decimal:2',
        'total' => 'decimal:2',
        'paid_amount' => 'decimal:2',
    ];

    public function radiusAccount()
    {
        return $this->belongsTo(RadiusAccount::class);
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    public function receipts()
    {
        return $this->hasMany(Receipt::class);
    }

    public function getBalanceAttribute()
    {
        return $this->total - $this->paid_amount;
    }

    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }
}
