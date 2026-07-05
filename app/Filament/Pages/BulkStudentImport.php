<?php
namespace App\Filament\Pages;

use App\Models\Department;
use App\Models\RadiusAccount;
use App\Models\RadCheck;
use Filament\Pages\Page;
use Filament\Forms;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BulkStudentImport extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-upload';
    protected static ?string $navigationGroup = 'User Management';
    protected static ?string $title = 'Bulk Student Import';
    protected static string $view = 'filament.pages.bulk-student-import';

    protected static function canAccess(): bool
    {
        return auth()->user()->can('admin.users');
    }

    public $csv_file;
    public $results = [];
    public $imported = 0;
    public $failed = 0;
    public $errors = [];

    protected function getFormSchema(): array
    {
        return [
            Forms\Components\FileUpload::make('csv_file')
                ->label('CSV File')
                ->acceptedFileTypes(['text/csv', 'text/plain', 'application/vnd.ms-excel'])
                ->required()
                ->helperText('Upload a CSV file with columns: student_id, first_name, last_name, email, phone, username, password, department_code, batch_year, program, account_type'),
        ];
    }

    public function import()
    {
        $this->validate();
        $this->imported = 0;
        $this->failed = 0;
        $this->errors = [];

        $path = \Illuminate\Support\Facades\Storage::disk(config('filament.default_filesystem_disk'))->path($this->csv_file);
        if (!file_exists($path)) {
            $this->errors[] = 'File not found at: ' . $path;
            return;
        }

        $rows = array_map('str_getcsv', file($path));
        $header = array_shift($rows);

        DB::beginTransaction();
        try {
            foreach ($rows as $index => $row) {
                $data = array_combine($header, $row);
                $lineNum = $index + 2;

                if (empty($data['username']) || empty($data['password'])) {
                    $this->failed++;
                    $this->errors[] = "Line {$lineNum}: username and password required";
                    continue;
                }

                $department = null;
                if (!empty($data['department_code'])) {
                    $department = Department::where('code', $data['department_code'])->first();
                }

                try {
                    $account = RadiusAccount::create([
                        'username' => $data['username'],
                        'student_id' => $data['student_id'] ?? null,
                        'staff_id' => $data['staff_id'] ?? null,
                        'password' => $data['password'],
                        'first_name' => $data['first_name'] ?? '',
                        'last_name' => $data['last_name'] ?? '',
                        'email' => $data['email'] ?? null,
                        'phone' => $data['phone'] ?? null,
                        'department_id' => $department ? $department->id : null,
                        'account_type' => $data['account_type'] ?? 'student',
                        'batch_year' => $data['batch_year'] ?? null,
                        'program' => $data['program'] ?? null,
                        'status' => 'active',
                    ]);

                    RadCheck::create([
                        'username' => $data['username'],
                        'attribute' => 'Cleartext-Password',
                        'op' => ':=',
                        'value' => $data['password'],
                    ]);

                    $this->imported++;
                } catch (\Exception $e) {
                    $this->failed++;
                    $this->errors[] = "Line {$lineNum}: {$e->getMessage()}";
                }
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            $this->errors[] = "Fatal error: {$e->getMessage()}";
        }

        $this->results = [
            'imported' => $this->imported,
            'failed' => $this->failed,
        ];
    }

    public function downloadSample()
    {
        $this->dispatchBrowserEvent('download-sample', [
            'url' => route('sample.csv.download'),
        ]);
    }
}
