<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BandwidthTracking extends Model
{
    use HasFactory;

    protected $fillable = [
        'radius_account_id', 'date', 'download_bytes', 'upload_bytes', 'total_bytes',
    ];

    protected $casts = ['date' => 'date'];

    public function radiusAccount()
    {
        return $this->belongsTo(RadiusAccount::class);
    }
}
