@extends('portal.layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold"><i class="fas fa-receipt mr-2 text-green-600"></i>Payment Receipts</h1>
    <a href="/portal/billing" class="text-sm text-indigo-600 hover:text-indigo-800">
        <i class="fas fa-arrow-left mr-1"></i>Back to Billing
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-gray-50 border-b">
                <th class="text-left p-3">Receipt #</th>
                <th class="text-left p-3">Invoice</th>
                <th class="text-left p-3">Amount</th>
                <th class="text-left p-3">Method</th>
                <th class="text-left p-3">Reference</th>
                <th class="text-left p-3">Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($receipts as $receipt)
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-3 font-mono text-xs">{{ $receipt->receipt_number }}</td>
                    <td class="p-3">{{ $receipt->invoice->invoice_number ?? '-' }}</td>
                    <td class="p-3 font-semibold">${{ number_format($receipt->amount, 2) }}</td>
                    <td class="p-3">
                        <span class="px-2 py-1 rounded text-xs bg-blue-100 text-blue-700">
                            {{ str_replace('_', ' ', ucfirst($receipt->payment_method)) }}
                        </span>
                    </td>
                    <td class="p-3 font-mono text-xs">{{ $receipt->reference ?? '-' }}</td>
                    <td class="p-3">{{ $receipt->payment_date ? $receipt->payment_date->format('M d, Y') : '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="p-6 text-center text-gray-400">No receipts yet.</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($receipts->hasPages())
        <div class="p-4 border-t">{{ $receipts->links() }}</div>
    @endif
</div>
@endsection
