<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\RadiusAccount;
use App\Models\Receipt;
use App\Services\PaymentManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PaymentWebhookController extends Controller
{
    public function handle(string $gateway, Request $request, PaymentManager $manager)
    {
        try {
            $gatewayInstance = $manager->gateway($gateway);
            $result = $gatewayInstance->processCallback($request->all());

            if (!$result['success']) {
                Log::warning("Payment callback failed for {$gateway}", $result);
                return response()->json(['status' => 'failed'], 200);
            }

            DB::transaction(function () use ($result, $gateway) {
                $reference = $result['reference'];
                $invoice = Invoice::where('invoice_number', $reference)->first();

                if (!$invoice) {
                    Log::warning("Invoice not found for reference: {$reference}");
                    return;
                }

                $receiptNumber = 'RCP-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6));

                Receipt::create([
                    'receipt_number' => $receiptNumber,
                    'radius_account_id' => $invoice->radius_account_id,
                    'invoice_id' => $invoice->id,
                    'amount' => $result['amount'] ?? $invoice->balance,
                    'payment_method' => $gateway,
                    'reference' => $result['transaction_id'] ?? $reference,
                    'payment_date' => now(),
                ]);

                $paid = $invoice->paid_amount + ($result['amount'] ?? $invoice->balance);
                $invoice->update([
                    'paid_amount' => $paid,
                    'status' => $paid >= $invoice->total ? 'paid' : 'partial',
                    'paid_at' => $paid >= $invoice->total ? now() : null,
                ]);

                if ($paid >= $invoice->total) {
                    $account = RadiusAccount::find($invoice->radius_account_id);
                    if ($account && $account->status === 'suspended') {
                        $account->update(['status' => 'active']);
                    }
                }
            });

            return response()->json(['status' => 'success']);
        } catch (\Exception $e) {
            Log::error("Webhook error for {$gateway}: " . $e->getMessage());
            return response()->json(['status' => 'error'], 500);
        }
    }
}
