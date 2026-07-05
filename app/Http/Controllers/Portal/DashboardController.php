<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\RadAcct;
use App\Models\RadiusAccount;
use App\Models\BandwidthTracking;

class DashboardController extends Controller
{
    public function index()
    {
        $account = RadiusAccount::find(session('portal_auth'));

        $activeSession = RadAcct::active()->where('username', $account->username)->first();

        $todayUsage = BandwidthTracking::where('radius_account_id', $account->id)
            ->whereDate('date', today())
            ->first();

        $recentSessions = RadAcct::where('username', $account->username)
            ->latest('acctstarttime')
            ->take(5)
            ->get();

        $totalDataUsed = RadAcct::where('username', $account->username)
            ->sum('acctinputoctets + acctoutputoctets');

        return view('portal.dashboard', compact(
            'account', 'activeSession', 'todayUsage',
            'recentSessions', 'totalDataUsed'
        ));
    }
}
