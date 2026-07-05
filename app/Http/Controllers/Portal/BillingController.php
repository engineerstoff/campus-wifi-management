<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\RadiusAccount;
use App\Models\Receipt;
use App\Services\PaymentManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BillingController extends Controller
{
    public function index()
    {
        $account = RadiusAccount::find(session('portal_auth'));

        $invoices = Invoice::where('radius_account_id', $account->id)
            ->latest()
            ->paginate(10);

        $balance = $account->balance;
        $totalDue = Invoice::where('radius_account_id', $account->id)
            ->whereIn('status', ['pending', 'overdue'])
            ->sum('total - paid_amount');

        return view('portal.billing', compact('account', 'invoices', 'balance', 'totalDue'));
    }

    public function payInvoice(Request $request, PaymentManager $manager)
    {
        $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
            'gateway' => 'required|in:mtn_momo,vodafone_cash,airtel_tigo',
            'phone' => 'required|string',
        ]);

        $account = RadiusAccount::find(session('portal_auth'));
        $invoice = Invoice::where('radius_account_id', $account->id)
            ->findOrFail($request->invoice_id);

        if (in_array($invoice->status, ['paid', 'cancelled'])) {
            return back()->with('error', 'Invoice is already ' . $invoice->status);
        }

        $reference = $invoice->invoice_number;
        $amount = $invoice->balance;

        $gateway = $manager->gateway($request->gateway);
        $result = $gateway->requestPayment($amount, $request->phone, $reference, [
            'invoice_id' => $invoice->id,
            'account_id' => $account->id,
        ]);

        if ($result['success']) {
            return back()->with('success', $result['message']);
        }

        return back()->with('error', $result['message']);
    }

    public function receipts()
    {
        $account = RadiusAccount::find(session('portal_auth'));
        $receipts = Receipt::where('radius_account_id', $account->id)
            ->latest()
            ->paginate(15);

        return view('portal.receipts', compact('account', 'receipts'));
    }
}
