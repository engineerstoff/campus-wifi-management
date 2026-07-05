<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Receipt extends Model
{
    use HasFactory;

    protected $fillable = [
        'receipt_number', 'radius_account_id', 'invoice_id',
        'amount', 'payment_method', 'reference', 'payment_date', 'notes',
    ];

    protected $casts = [
        'payment_date' => 'date',
        'amount' => 'decimal:2',
    ];

    public function radiusAccount()
    {
        return $this->belongsTo(RadiusAccount::class);
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }
}
