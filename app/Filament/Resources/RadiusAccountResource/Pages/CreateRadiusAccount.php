<?php

namespace App\Filament\Resources\RadiusAccountResource\Pages;

use App\Filament\Resources\RadiusAccountResource;
use App\Models\RadCheck;
use Filament\Resources\Pages\CreateRecord;

class CreateRadiusAccount extends CreateRecord
{
    protected static string $resource = RadiusAccountResource::class;

    protected function afterCreate(): void
    {
        $account = $this->record;

        RadCheck::create([
            'username' => $account->username,
            'attribute' => 'Cleartext-Password',
            'op' => ':=',
            'value' => $account->password,
        ]);

        if ($account->plan && $account->plan->data_limit) {
            RadCheck::create([
                'username' => $account->username,
                'attribute' => 'Max-Total-Octets',
                'op' => ':=',
                'value' => $account->plan->data_limit * 1024 * 1024,
            ]);
        }
    }
}
