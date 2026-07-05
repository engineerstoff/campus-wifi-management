<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RadAcct extends Model
{
    protected $table = 'radacct';
    public $timestamps = false;

    protected $fillable = [
        'acctsessionid', 'acctuniqueid', 'username', 'groupname',
        'realm', 'nasipaddress', 'nasportid', 'nasporttype',
        'acctstarttime', 'acctstoptime', 'acctsessiontime',
        'acctauthentic', 'acctinputoctets', 'acctoutputoctets',
        'acctterminatecause', 'servicetype', 'framedprotocol',
        'framedipaddress', 'calledstationid', 'callingstationid',
    ];

    public function scopeActive($query)
    {
        return $query->whereNull('acctstoptime');
    }
}
