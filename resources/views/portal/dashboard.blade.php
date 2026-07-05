@extends('portal.layouts.app')

@section('content')
<div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4 mb-6">
    <div class="bg-white rounded-lg shadow p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Account Status</p>
                <p class="text-lg font-semibold mt-1">
                    <span class="px-2 py-1 rounded text-xs {{ $account->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ ucfirst($account->status) }}
                    </span>
                </p>
            </div>
            <i class="fas fa-user-circle text-3xl text-gray-300"></i>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Online Status</p>
                <p class="text-lg font-semibold mt-1">
                    @if($activeSession)
                        <span class="text-green-600"><i class="fas fa-circle text-xs mr-1"></i>Online</span>
                    @else
                        <span class="text-gray-400"><i class="fas fa-circle text-xs mr-1"></i>Offline</span>
                    @endif
                </p>
            </div>
            <i class="fas fa-signal text-3xl text-gray-300"></i>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Plan</p>
                <p class="text-lg font-semibold mt-1 text-indigo-600">
                    {{ $account->plan->name ?? 'No Plan' }}
                </p>
            </div>
            <i class="fas fa-tag text-3xl text-gray-300"></i>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Balance</p>
                <p class="text-lg font-semibold mt-1 {{ $account->balance >= 0 ? 'text-green-600' : 'text-red-600' }}">
                    ${{ number_format($account->balance, 2) }}
                </p>
            </div>
            <i class="fas fa-wallet text-3xl text-gray-300"></i>
        </div>
    </div>
</div>

<div class="grid gap-6 lg:grid-cols-2">
    <div class="bg-white rounded-lg shadow p-5">
        <h2 class="text-lg font-semibold mb-4"><i class="fas fa-chart-bar mr-2 text-indigo-600"></i>Today's Usage</h2>
        @if($todayUsage)
            <div class="space-y-3">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Download</span>
                    <span class="font-medium">{{ round($todayUsage->download_bytes / 1048576, 2) }} MB</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Upload</span>
                    <span class="font-medium">{{ round($todayUsage->upload_bytes / 1048576, 2) }} MB</span>
                </div>
                <div class="flex justify-between text-sm border-t pt-2">
                    <span class="text-gray-700 font-medium">Total</span>
                    <span class="font-bold text-indigo-600">{{ round($todayUsage->total_bytes / 1048576, 2) }} MB</span>
                </div>
            </div>
        @else
            <p class="text-gray-400 text-sm">No usage data for today.</p>
        @endif

        @if($account->plan && $account->plan->data_limit)
            <div class="mt-4">
                @php $pct = $account->plan->data_limit > 0 ? round(($account->total_data_used / ($account->plan->data_limit * 1048576)) * 100, 1) : 0; @endphp
                <div class="flex justify-between text-xs text-gray-500 mb-1">
                    <span>Usage ({{ $pct }}%)</span>
                    <span>{{ $account->data_used_formatted }} / {{ round($account->plan->data_limit) }} MB</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="h-2 rounded-full {{ $pct > 90 ? 'bg-red-500' : ($pct > 70 ? 'bg-yellow-500' : 'bg-indigo-500') }}"
                         style="width: {{ min($pct, 100) }}%"></div>
                </div>
            </div>
        @endif
    </div>

    <div class="bg-white rounded-lg shadow p-5">
        <h2 class="text-lg font-semibold mb-4"><i class="fas fa-clock mr-2 text-indigo-600"></i>Recent Sessions</h2>
        @if($recentSessions->count())
            <div class="space-y-3">
                @foreach($recentSessions as $session)
                    <div class="flex justify-between text-sm border-b pb-2">
                        <div>
                            <p class="font-medium">{{ $session->acctstarttime ? $session->acctstarttime->format('M d, H:i') : 'N/A' }}</p>
                            <p class="text-xs text-gray-400">
                                {{ $session->acctsessiontime ? gmdate('H:i:s', $session->acctsessiontime) : 'Active' }}
                                &middot;
                                {{ round(($session->acctinputoctets + $session->acctoutputoctets) / 1048576, 2) }} MB
                            </p>
                        </div>
                        <span class="text-xs {{ $session->acctstoptime ? 'text-gray-400' : 'text-green-600' }}">
                            {{ $session->acctstoptime ? 'Ended' : 'Active' }}
                        </span>
                    </div>
                @endforeach
            </div>
            <a href="/portal/usage" class="text-sm text-indigo-600 hover:text-indigo-800 mt-3 inline-block">
                View all sessions &rarr;
            </a>
        @else
            <p class="text-gray-400 text-sm">No recent sessions.</p>
        @endif
    </div>
</div>

<div class="grid gap-6 lg:grid-cols-3 mt-6">
    <a href="/portal/usage" class="bg-white rounded-lg shadow p-5 hover:shadow-md transition flex items-center space-x-4">
        <i class="fas fa-chart-line text-3xl text-indigo-600"></i>
        <div>
            <h3 class="font-semibold">Usage History</h3>
            <p class="text-sm text-gray-500">View detailed session logs</p>
        </div>
    </a>
    <a href="/portal/billing" class="bg-white rounded-lg shadow p-5 hover:shadow-md transition flex items-center space-x-4">
        <i class="fas fa-file-invoice text-3xl text-green-600"></i>
        <div>
            <h3 class="font-semibold">Billing & Payments</h3>
            <p class="text-sm text-gray-500">View invoices and pay online</p>
        </div>
    </a>
    <a href="/portal/devices" class="bg-white rounded-lg shadow p-5 hover:shadow-md transition flex items-center space-x-4">
        <i class="fas fa-laptop text-3xl text-purple-600"></i>
        <div>
            <h3 class="font-semibold">My Devices</h3>
            <p class="text-sm text-gray-500">Register or remove devices</p>
        </div>
    </a>
</div>
@endsection
