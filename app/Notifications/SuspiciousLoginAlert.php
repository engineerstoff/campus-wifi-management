<?php

namespace App\Notifications;

use App\Models\RadiusAccount;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class SuspiciousLoginAlert extends Notification
{
    use Queueable;

    public RadiusAccount $account;
    public string $reason;
    public array $sessionData;

    public function __construct(RadiusAccount $account, string $reason, array $sessionData = [])
    {
        $this->account = $account;
        $this->reason = $reason;
        $this->sessionData = $sessionData;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'title' => 'Suspicious Login Detected',
            'message' => "Suspicious login for {$this->account->username}: {$this->reason}",
            'account_id' => $this->account->id,
            'username' => $this->account->username,
            'reason' => $this->reason,
            'nas_ip' => $this->sessionData['nasipaddress'] ?? null,
            'mac' => $this->sessionData['callingstationid'] ?? null,
            'ip' => $this->sessionData['framedipaddress'] ?? null,
            'time' => now()->toDateTimeString(),
            'level' => 'danger',
        ];
    }
}
