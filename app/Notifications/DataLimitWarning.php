<?php

namespace App\Notifications;

use App\Models\RadiusAccount;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class DataLimitWarning extends Notification
{
    use Queueable;

    public RadiusAccount $account;
    public float $usagePercent;
    public string $threshold;

    public function __construct(RadiusAccount $account, float $usagePercent, string $threshold)
    {
        $this->account = $account;
        $this->usagePercent = $usagePercent;
        $this->threshold = $threshold;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'title' => 'Data Limit Warning',
            'message' => "{$this->account->full_name} ({$this->account->username}) has used {$this->usagePercent}% of their data limit.",
            'account_id' => $this->account->id,
            'username' => $this->account->username,
            'usage_percent' => $this->usagePercent,
            'threshold' => $this->threshold,
            'level' => $this->usagePercent >= 100 ? 'danger' : ($this->usagePercent >= 90 ? 'warning' : 'info'),
        ];
    }
}
