<x-filament::page>
    @if($results)
        <x-filament::card class="mb-4">
            <div class="space-y-2">
                <p class="text-lg font-medium text-green-600">Import Complete</p>
                <p>Successfully imported: <strong>{{ $results['imported'] }}</strong></p>
                <p>Failed: <strong>{{ $results['failed'] }}</strong></p>
            </div>
            @if(count($errors))
                <div class="mt-4">
                    <p class="font-medium text-red-600">Errors:</p>
                    <ul class="list-disc list-inside text-sm">
                        @foreach($errors as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </x-filament::card>
    @endif

    <x-filament::card>
        <div class="space-y-4">
            <div class="flex justify-between items-center">
                <h3 class="text-lg font-medium">Upload Student CSV</h3>
                <a href="{{ url('admin/bulk-import/download-sample') }}" class="text-primary-600 hover:underline text-sm">
                    Download Sample CSV
                </a>
            </div>
            <p class="text-sm text-gray-500">
                Upload a CSV file with student information. Columns: student_id, first_name, last_name, email, phone, username, password, department_code, batch_year, program, account_type
            </p>
            {{ $this->form }}
            <x-filament::button wire:click="import" class="mt-4">
                Import Students
            </x-filament::button>
        </div>
    </x-filament::card>
</x-filament::page>
