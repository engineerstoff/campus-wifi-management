<?php

namespace App\Console\Commands;

use App\Models\RadAcct;
use App\Models\RadiusAccount;
use App\Models\User;
use App\Notifications\SuspiciousLoginAlert;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class DetectSuspiciousLogins extends Command
{
    protected $signature = 'alerts:detect-suspicious-logins';
    protected $description = 'Detect suspicious login activity';

    public function handle()
    {
        $admins = User::whereIn('role', ['super_admin', 'admin', 'it_staff'])->get();
        $found = 0;

        // 1. Multiple concurrent sessions from different NAS locations
        $multiLocation = RadAcct::active()
            ->select('username', DB::raw('COUNT(DISTINCT nasipaddress) as location_count'))
            ->groupBy('username')
            ->having('location_count', '>=', 3)
            ->get();

        foreach ($multiLocation as $row) {
            $account = RadiusAccount::where('username', $row->username)->first();
            if (!$account) continue;

            $sessions = RadAcct::active()->where('username', $row->username)->get();
            $reason = "User has active sessions from {$row->location_count} different locations simultaneously";

            foreach ($admins as $admin) {
                $admin->notify(new SuspiciousLoginAlert(
                    $account,
                    $reason,
                    $sessions->first()->toArray()
                ));
            }
            $found++;
        }

        // 2. Rapid reconnect patterns (10+ auth attempts in 5 minutes)
        $oneHourAgo = now()->subHour();
        $rapidReconnects = RadAcct::select('username', DB::raw('COUNT(*) as attempt_count'))
            ->where('acctstarttime', '>=', $oneHourAgo)
            ->where('acctterminatecause', 'User-Request')
            ->groupBy('username')
            ->having('attempt_count', '>=', 10)
            ->get();

        foreach ($rapidReconnects as $row) {
            $account = RadiusAccount::where('username', $row->username)->first();
            if (!$account) continue;

            $reason = "{$row->attempt_count} reconnection attempts in the last hour";

            foreach ($admins as $admin) {
                $admin->notify(new SuspiciousLoginAlert($account, $reason));
            }
            $found++;
        }

        if ($found > 0) {
            $this->warn("Found {$found} suspicious activities.");
        } else {
            $this->info('No suspicious activity detected.');
        }

        return 0;
    }
}
