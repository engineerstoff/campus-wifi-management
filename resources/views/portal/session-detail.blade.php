@extends('portal.layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold"><i class="fas fa-info-circle mr-2 text-indigo-600"></i>Session Details</h1>
        <a href="/portal/usage" class="text-sm text-indigo-600 hover:text-indigo-800">
            <i class="fas fa-arrow-left mr-1"></i>Back to Usage
        </a>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="grid gap-4 md:grid-cols-2">
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide">Username</p>
                <p class="font-medium">{{ $session->username }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide">NAS IP / Location</p>
                <p class="font-medium">{{ $session->nasipaddress }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide">Start Time</p>
                <p class="font-medium">{{ $session->acctstarttime ? $session->acctstarttime->format('M d, Y H:i:s') : 'N/A' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide">End Time</p>
                <p class="font-medium">{{ $session->acctstoptime ? $session->acctstoptime->format('M d, Y H:i:s') : 'Active' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide">Duration</p>
                <p class="font-medium">{{ $session->acctsessiontime ? gmdate('H:i:s', $session->acctsessiontime) : 'Active' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide">Termination Cause</p>
                <p class="font-medium">{{ $session->acctterminatecause ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide">Data Downloaded</p>
                <p class="font-medium">{{ round($session->acctinputoctets / 1048576, 2) }} MB</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide">Data Uploaded</p>
                <p class="font-medium">{{ round($session->acctoutputoctets / 1048576, 2) }} MB</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide">MAC Address</p>
                <p class="font-mono text-sm">{{ $session->callingstationid ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide">IP Address</p>
                <p class="font-medium">{{ $session->framedipaddress ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide">NAS Port</p>
                <p class="font-medium">{{ $session->nasportid ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide">Service Type</p>
                <p class="font-medium">{{ $session->servicetype ?? '-' }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
