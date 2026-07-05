@extends('portal.layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold"><i class="fas fa-laptop mr-2 text-purple-600"></i>My Devices</h1>
    <a href="/portal/dashboard" class="text-sm text-indigo-600 hover:text-indigo-800">
        <i class="fas fa-arrow-left mr-1"></i>Back to Dashboard
    </a>
</div>

<div class="grid gap-6 lg:grid-cols-2">
    <div class="bg-white rounded-lg shadow p-5">
        <h2 class="text-lg font-semibold mb-4"><i class="fas fa-plus-circle mr-2 text-purple-600"></i>Register New Device</h2>
        <form method="POST" action="/portal/devices" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1">MAC Address</label>
                <input type="text" name="mac_address" required
                    placeholder="AA:BB:CC:DD:EE:FF"
                    class="w-full border rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-purple-500 font-mono"
                    pattern="^([0-9A-Fa-f]{2}[:]){5}([0-9A-Fa-f]{2})$"
                    title="Format: AA:BB:CC:DD:EE:FF">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Device Name (optional)</label>
                <input type="text" name="device_name" placeholder="e.g., My Laptop"
                    class="w-full border rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-purple-500">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Device Type (optional)</label>
                <select name="device_type" class="w-full border rounded-lg px-4 py-2.5">
                    <option value="">Select type...</option>
                    <option value="smartphone">Smartphone</option>
                    <option value="laptop">Laptop</option>
                    <option value="tablet">Tablet</option>
                    <option value="desktop">Desktop</option>
                    <option value="other">Other</option>
                </select>
            </div>
            <button type="submit"
                class="bg-purple-600 text-white px-6 py-2.5 rounded-lg hover:bg-purple-700">
                <i class="fas fa-save mr-2"></i>Register Device
            </button>
        </form>
    </div>

    <div class="bg-white rounded-lg shadow p-5">
        <h2 class="text-lg font-semibold mb-4"><i class="fas fa-list mr-2 text-purple-600"></i>Registered Devices</h2>
        @if($devices->count())
            <div class="space-y-3">
                @foreach($devices as $device)
                    <div class="flex items-center justify-between border-b pb-3">
                        <div>
                            <p class="font-mono text-sm">{{ $device->mac_address }}</p>
                            <p class="text-xs text-gray-500">
                                {{ $device->device_name ?? 'Unnamed' }}
                                @if($device->device_type)
                                    &middot; {{ ucfirst($device->device_type) }}
                                @endif
                            </p>
                        </div>
                        <div class="flex items-center space-x-3">
                            <span class="px-2 py-1 rounded text-xs
                                @if($device->status === 'approved') bg-green-100 text-green-700
                                @elseif($device->status === 'pending') bg-yellow-100 text-yellow-700
                                @else bg-red-100 text-red-700 @endif
                            ">{{ ucfirst($device->status) }}</span>
                            <form method="POST" action="/portal/devices/{{ $device->id }}" onsubmit="return confirm('Remove this device?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 text-sm">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-400 text-sm">No devices registered yet.</p>
        @endif
    </div>
</div>
@endsection
