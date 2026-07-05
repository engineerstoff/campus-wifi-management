@extends('portal.layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold"><i class="fas fa-chart-line mr-2 text-indigo-600"></i>Usage History</h1>
    <a href="/portal/dashboard" class="text-sm text-indigo-600 hover:text-indigo-800">
        <i class="fas fa-arrow-left mr-1"></i>Back to Dashboard
    </a>
</div>

<div class="grid gap-6 md:grid-cols-3 mb-6">
    <div class="bg-white rounded-lg shadow p-5">
        <p class="text-sm text-gray-500">Total Data Used</p>
        <p class="text-2xl font-bold text-indigo-600">{{ round($totalData / 1073741824, 2) }} GB</p>
    </div>
    <div class="bg-white rounded-lg shadow p-5">
        <p class="text-sm text-gray-500">Total Time Online</p>
        <p class="text-2xl font-bold text-indigo-600">{{ gmdate('H:i:s', $totalTime) }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-5">
        <p class="text-sm text-gray-500">Total Sessions</p>
        <p class="text-2xl font-bold text-indigo-600">{{ $sessions->total() }}</p>
    </div>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="p-4 border-b bg-gray-50">
        <form method="GET" class="flex flex-wrap gap-4 items-end">
            <div>
                <label class="block text-xs text-gray-500 mb-1">From</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}"
                    class="border rounded px-3 py-1.5 text-sm">
            </div>
            <div>
                <label class="block text-xs text-gray-500 mb-1">To</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}"
                    class="border rounded px-3 py-1.5 text-sm">
            </div>
            <button type="submit" class="bg-indigo-600 text-white px-4 py-1.5 rounded text-sm hover:bg-indigo-700">
                <i class="fas fa-filter mr-1"></i>Filter
            </button>
            @if(request()->anyFilled(['date_from', 'date_to']))
                <a href="/portal/usage" class="text-sm text-gray-500 hover:text-gray-700">Clear filters</a>
            @endif
        </form>
    </div>

    <table class="w-full text-sm">
        <thead>
            <tr class="bg-gray-50 border-b">
                <th class="text-left p-3">Start Time</th>
                <th class="text-left p-3">End Time</th>
                <th class="text-left p-3">Duration</th>
                <th class="text-left p-3">Data Used</th>
                <th class="text-left p-3">Location</th>
                <th class="text-left p-3">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sessions as $session)
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-3">{{ $session->acctstarttime ? $session->acctstarttime->format('M d, Y H:i:s') : 'N/A' }}</td>
                    <td class="p-3">{{ $session->acctstoptime ? $session->acctstoptime->format('M d, Y H:i:s') : '-' }}</td>
                    <td class="p-3">{{ $session->acctsessiontime ? gmdate('H:i:s', $session->acctsessiontime) : 'Active' }}</td>
                    <td class="p-3">{{ round(($session->acctinputoctets + $session->acctoutputoctets) / 1048576, 2) }} MB</td>
                    <td class="p-3">{{ $session->nasipaddress ?? '-' }}</td>
                    <td class="p-3">
                        @if($session->acctstoptime)
                            <span class="text-xs bg-gray-100 px-2 py-1 rounded">{{ $session->acctterminatecause ?? 'ended' }}</span>
                        @else
                            <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded">Active</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="p-6 text-center text-gray-400">No sessions found.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="p-4 border-t">
        {{ $sessions->links() }}
    </div>
</div>
@endsection
