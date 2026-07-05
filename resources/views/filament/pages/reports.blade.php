<x-filament::page>
    <div class="space-y-6">
        <div class="grid gap-4 lg:grid-cols-3">
            <x-filament::stats.card label="Students" value="{{ $totalStudents }}" icon="heroicon-o-academic-cap" color="primary" />
            <x-filament::stats.card label="Staff" value="{{ $totalStaff }}" icon="heroicon-o-briefcase" color="warning" />
            <x-filament::stats.card label="Active Accounts" value="{{ $activeUsers }}" icon="heroicon-o-user-check" color="success" />
            <x-filament::stats.card label="Total Revenue" value="${{ number_format($totalRevenue, 2) }}" icon="heroicon-o-cash" color="primary" />
            <x-filament::stats.card label="Registered Devices" value="{{ $totalDevices }}" description="{{ $pendingDevices }} pending approval" icon="heroicon-o-device-mobile" color="info" />
            <x-filament::stats.card label="Vouchers" value="{{ $usedVouchers }}/{{ $totalVouchers }}" description="Used / Total" icon="heroicon-o-ticket" color="warning" />
        </div>

        <div class="grid gap-4 lg:grid-cols-2">
            <x-filament::card>
                <h3 class="text-lg font-medium mb-4">Users by Department</h3>
                <table class="w-full text-sm">
                    <thead><tr class="border-b"><th class="text-left py-2">Department</th><th class="text-right py-2">Users</th></tr></thead>
                    <tbody>
                        @foreach($departmentCounts as $row)
                            <tr class="border-b"><td class="py-2">{{ $row['name'] }}</td><td class="text-right py-2">{{ $row['total'] }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </x-filament::card>
            <x-filament::card>
                <h3 class="text-lg font-medium mb-4">Account Type Breakdown</h3>
                <table class="w-full text-sm">
                    <thead><tr class="border-b"><th class="text-left py-2">Type</th><th class="text-right py-2">Count</th></tr></thead>
                    <tbody>
                        @foreach($accountTypeBreakdown as $row)
                            <tr class="border-b"><td class="py-2 capitalize">{{ $row['account_type'] }}</td><td class="text-right py-2">{{ $row['total'] }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </x-filament::card>
        </div>
    </div>
</x-filament::page>
