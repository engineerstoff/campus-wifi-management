@extends('portal.layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold"><i class="fas fa-file-invoice mr-2 text-green-600"></i>Billing & Payments</h1>
    <a href="/portal/dashboard" class="text-sm text-indigo-600 hover:text-indigo-800">
        <i class="fas fa-arrow-left mr-1"></i>Back to Dashboard
    </a>
</div>

<div class="grid gap-6 md:grid-cols-3 mb-6">
    <div class="bg-white rounded-lg shadow p-5">
        <p class="text-sm text-gray-500">Current Balance</p>
        <p class="text-2xl font-bold {{ $account->balance >= 0 ? 'text-green-600' : 'text-red-600' }}">
            ${{ number_format($account->balance, 2) }}
        </p>
    </div>
    <div class="bg-white rounded-lg shadow p-5">
        <p class="text-sm text-gray-500">Outstanding</p>
        <p class="text-2xl font-bold text-orange-600">${{ number_format($totalDue, 2) }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-5">
        <p class="text-sm text-gray-500">Plan</p>
        <p class="text-lg font-bold text-indigo-600">{{ $account->plan->name ?? 'No Plan' }}</p>
        @if($account->plan)
            <p class="text-xs text-gray-400">${{ number_format($account->plan->price, 2) }}/{{ $account->plan->type }}</p>
        @endif
    </div>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <h2 class="text-lg font-semibold p-4 border-b bg-gray-50">
        <i class="fas fa-receipt mr-2"></i>Invoices
    </h2>
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-gray-50 border-b">
                <th class="text-left p-3">Invoice #</th>
                <th class="text-left p-3">Plan</th>
                <th class="text-left p-3">Amount</th>
                <th class="text-left p-3">Paid</th>
                <th class="text-left p-3">Balance</th>
                <th class="text-left p-3">Due Date</th>
                <th class="text-left p-3">Status</th>
                <th class="text-left p-3">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($invoices as $invoice)
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-3 font-mono text-xs">{{ $invoice->invoice_number }}</td>
                    <td class="p-3">{{ $invoice->plan->name ?? '-' }}</td>
                    <td class="p-3">${{ number_format($invoice->total, 2) }}</td>
                    <td class="p-3">${{ number_format($invoice->paid_amount, 2) }}</td>
                    <td class="p-3 font-semibold">${{ number_format($invoice->balance, 2) }}</td>
                    <td class="p-3">{{ $invoice->due_date ? $invoice->due_date->format('M d, Y') : '-' }}</td>
                    <td class="p-3">
                        <span class="px-2 py-1 rounded text-xs
                            @if($invoice->status === 'paid') bg-green-100 text-green-700
                            @elseif($invoice->status === 'pending') bg-yellow-100 text-yellow-700
                            @elseif($invoice->status === 'overdue') bg-red-100 text-red-700
                            @else bg-gray-100 text-gray-700 @endif
                        ">{{ ucfirst($invoice->status) }}</span>
                    </td>
                    <td class="p-3">
                        @if(!in_array($invoice->status, ['paid', 'cancelled']))
                            <button onclick="openPaymentModal('{{ $invoice->id }}', '{{ $invoice->balance }}', '{{ $invoice->invoice_number }}')"
                                class="text-xs bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700">
                                Pay Now
                            </button>
                        @else
                            <span class="text-xs text-green-600"><i class="fas fa-check"></i></span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="p-6 text-center text-gray-400">No invoices found.</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($invoices->hasPages())
        <div class="p-4 border-t">{{ $invoices->links() }}</div>
    @endif
</div>

<div class="mt-4">
    <a href="/portal/receipts" class="text-sm text-indigo-600 hover:text-indigo-800">
        <i class="fas fa-receipt mr-1"></i>View Payment Receipts
    </a>
</div>

<div id="paymentModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-xl p-6 w-full max-w-md">
        <h3 class="text-lg font-semibold mb-4">Make Payment</h3>
        <form method="POST" action="/portal/billing/pay">
            @csrf
            <input type="hidden" name="invoice_id" id="modal_invoice_id">

            <div class="mb-4">
                <label class="block text-sm mb-1">Invoice</label>
                <p id="modal_invoice_ref" class="font-mono text-sm bg-gray-100 px-3 py-2 rounded"></p>
            </div>
            <div class="mb-4">
                <label class="block text-sm mb-1">Amount Due</label>
                <p id="modal_amount" class="text-2xl font-bold text-indigo-600"></p>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Payment Method</label>
                <select name="gateway" required class="w-full border rounded-lg px-4 py-2.5">
                    <option value="mtn_momo">MTN Mobile Money</option>
                    <option value="vodafone_cash">Vodafone Cash</option>
                    <option value="airtel_tigo">AirtelTigo Money</option>
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Phone Number</label>
                <input type="tel" name="phone" required placeholder="055XXXXXXX"
                    class="w-full border rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-indigo-500">
            </div>
            <div class="flex gap-3">
                <button type="submit" class="flex-1 bg-green-600 text-white py-2.5 rounded-lg hover:bg-green-700">
                    <i class="fas fa-credit-card mr-2"></i>Pay Now
                </button>
                <button type="button" onclick="closePaymentModal()"
                    class="flex-1 bg-gray-200 text-gray-700 py-2.5 rounded-lg hover:bg-gray-300">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openPaymentModal(id, amount, ref) {
    document.getElementById('modal_invoice_id').value = id;
    document.getElementById('modal_invoice_ref').textContent = ref;
    document.getElementById('modal_amount').textContent = '$' + parseFloat(amount).toFixed(2);
    document.getElementById('paymentModal').classList.remove('hidden');
    document.getElementById('paymentModal').classList.add('flex');
}

function closePaymentModal() {
    document.getElementById('paymentModal').classList.add('hidden');
    document.getElementById('paymentModal').classList.remove('flex');
}
</script>
@endsection
