<?php

namespace App\Console\Commands;

use App\Models\RadiusAccount;
use App\Models\User;
use App\Notifications\DataLimitWarning;
use Illuminate\Console\Command;

class CheckDataLimits extends Command
{
    protected $signature = 'alerts:check-data-limits';
    protected $description = 'Check data usage against plan limits and send warnings';

    public function handle()
    {
        $admins = User::whereIn('role', ['super_admin', 'admin', 'it_staff'])->get();

        RadiusAccount::whereHas('plan', fn ($q) => $q->whereNotNull('data_limit')->where('data_limit', '>', 0))
            ->where('status', 'active')
            ->chunk(100, function ($accounts) use ($admins) {
                foreach ($accounts as $account) {
                    $limitBytes = $account->plan->data_limit * 1048576;
                    if ($limitBytes <= 0) continue;

                    $usagePercent = round(($account->total_data_used / $limitBytes) * 100, 1);

                    if ($usagePercent >= 100) {
                        $account->update(['status' => 'suspended']);
                        $this->warn("Suspended {$account->username} - exceeded data limit");
                    }

                    if ($usagePercent >= 90) {
                        foreach ($admins as $admin) {
                            $admin->notify(new DataLimitWarning($account, $usagePercent, '90%'));
                        }
                    }

                    if ($usagePercent >= 100) {
                        foreach ($admins as $admin) {
                            $admin->notify(new DataLimitWarning($account, $usagePercent, '100% - Suspended'));
                        }
                    }
                }
            });

        $this->info('Data limit check complete.');
        return 0;
    }
}
