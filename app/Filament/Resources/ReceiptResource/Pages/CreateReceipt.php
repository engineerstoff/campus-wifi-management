<?php

namespace App\Filament\Resources\ReceiptResource\Pages;

use App\Filament\Resources\ReceiptResource;
use Filament\Resources\Pages\CreateRecord;

class CreateReceipt extends CreateRecord
{
    protected static string $resource = ReceiptResource::class;

    protected function afterCreate(): void
    {
        $receipt = $this->record;

        if ($receipt->invoice) {
            $invoice = $receipt->invoice;
            $invoice->paid_amount = ($invoice->paid_amount ?? 0) + $receipt->amount;
            if ($invoice->paid_amount >= $invoice->total) {
                $invoice->status = 'paid';
                $invoice->paid_at = now();
            } else {
                $invoice->status = 'partial';
            }
            $invoice->save();
        }

        if ($receipt->radiusAccount) {
            $account = $receipt->radiusAccount;
            $account->balance = ($account->balance ?? 0) + $receipt->amount;
            $account->save();
        }
    }
}
