<x-filament::page>
    <div class="space-y-4">
        <div class="bg-white rounded-lg shadow p-4">
            <form method="GET" action="" class="grid gap-4 md:grid-cols-5">
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Username</label>
                    <input type="text" name="usernameFilter" value="{{ $usernameFilter }}"
                        class="w-full border rounded px-3 py-2 text-sm" placeholder="Search...">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">From</label>
                    <input type="date" name="dateFrom" value="{{ $dateFrom }}"
                        class="w-full border rounded px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">To</label>
                    <input type="date" name="dateTo" value="{{ $dateTo }}"
                        class="w-full border rounded px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">NAS Location</label>
                    <select name="nasFilter" class="w-full border rounded px-3 py-2 text-sm">
                        <option value="">All</option>
                        @foreach(\App\Models\Nas::all() as $nas)
                            <option value="{{ $nas->nasname }}" {{ $nasFilter === $nas->nasname ? 'selected' : '' }}>
                                {{ $nas->shortname }} ({{ $nas->building }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Status</label>
                    <select name="statusFilter" class="w-full border rounded px-3 py-2 text-sm">
                        <option value="">All</option>
                        <option value="active" {{ $statusFilter === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="ended" {{ $statusFilter === 'ended' ? 'selected' : '' }}>Ended</option>
                    </select>
                </div>
                <div class="md:col-span-5 flex gap-2">
                    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded text-sm hover:bg-indigo-700">
                        <i class="fas fa-filter mr-1"></i>Apply Filters
                    </button>
                    <a href="{{ url('/admin/login-activity') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded text-sm hover:bg-gray-300">
                        Clear
                    </a>
                </div>
            </form>
        </div>

        {{ $this->table }}
    </div>

    <div x-data="{ open: false, session: null, nas: null, account: null }"
         x-on:open-session-detail.window="open = true; session = $event.detail.session; nas = $event.detail.nas; account = $event.detail.account"
         x-show="open"
         class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center"
         x-cloak>
        <div class="bg-white rounded-xl p-6 w-full max-w-2xl max-h-screen overflow-y-auto" @@click.stop>
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold">Session Details</h3>
                <button @@click="open = false" class="text-gray-400 hover:text-gray-600">&times;</button>
            </div>
            <template x-if="session">
                <div class="space-y-3 text-sm">
                    <div class="grid grid-cols-2 gap-3">
                        <div><span class="text-gray-500">Username:</span> <span class="font-medium" x-text="session.username"></span></div>
                        <div><span class="text-gray-500">Full Name:</span> <span class="font-medium" x-text="account?.first_name + ' ' + account?.last_name || '-'"></span></div>
                        <div><span class="text-gray-500">Start Time:</span> <span x-text="session.acctstarttime"></span></div>
                        <div><span class="text-gray-500">End Time:</span> <span x-text="session.acctstoptime || 'Active'"></span></div>
                        <div><span class="text-gray-500">Duration:</span> <span x-text="session.acctsessiontime"></span></div>
                        <div><span class="text-gray-500">Termination:</span> <span x-text="session.acctterminatecause || '-'"></span></div>
                        <div><span class="text-gray-500">NAS Location:</span> <span x-text="nas ? nas.shortname + ' (' + nas.building + ')' : session.nasipaddress"></span></div>
                        <div><span class="text-gray-500">MAC Address:</span> <span class="font-mono text-xs" x-text="session.callingstationid"></span></div>
                        <div><span class="text-gray-500">IP Address:</span> <span x-text="session.framedipaddress"></span></div>
                        <div><span class="text-gray-500">NAS Port:</span> <span x-text="session.nasportid || '-'"></span></div>
                        <div><span class="text-gray-500">Input Octets:</span> <span x-text="session.acctinputoctets"></span></div>
                        <div><span class="text-gray-500">Output Octets:</span> <span x-text="session.acctoutputoctets"></span></div>
                    </div>
                    <div class="flex justify-end pt-3 border-t">
                        <button @@click="open = false" class="bg-gray-200 px-4 py-2 rounded hover:bg-gray-300 text-sm">Close</button>
                    </div>
                </div>
            </template>
        </div>
    </div>
</x-filament::page>
