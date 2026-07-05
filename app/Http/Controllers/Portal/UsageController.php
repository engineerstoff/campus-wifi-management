<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\RadAcct;
use App\Models\RadiusAccount;
use Illuminate\Http\Request;

class UsageController extends Controller
{
    public function index(Request $request)
    {
        $account = RadiusAccount::find(session('portal_auth'));

        $query = RadAcct::where('username', $account->username);

        if ($request->filled('date_from')) {
            $query->where('acctstarttime', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('acctstarttime', '<=', $request->date_to . ' 23:59:59');
        }

        $sessions = $query->latest('acctstarttime')->paginate(20);

        $totalData = RadAcct::where('username', $account->username)
            ->sum('acctinputoctets + acctoutputoctets');

        $totalTime = RadAcct::where('username', $account->username)
            ->sum('acctsessiontime');

        return view('portal.usage', compact('account', 'sessions', 'totalData', 'totalTime'));
    }

    public function sessionDetail($radAcctId)
    {
        $account = RadiusAccount::find(session('portal_auth'));
        $session = RadAcct::where('username', $account->username)
            ->findOrFail($radAcctId);

        return view('portal.session-detail', compact('account', 'session'));
    }
}
