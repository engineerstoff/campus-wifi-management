<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use App\Models\RadiusAccount;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class GenerateInvoices extends Command
{
    protected $signature = 'invoices:generate {--type=daily : daily|monthly}';
    protected $description = 'Generate invoices for active users based on their plan';

    public function handle()
    {
        $type = $this->option('type');
        $this->info("Starting {$type} invoice generation...");

        $query = RadiusAccount::where('status', 'active')->whereHas('plan');

        if ($type === 'daily') {
            $query->whereHas('plan', fn ($q) => $q->where('type', 'daily')->orWhere('type', 'hourly'));
        } else {
            $query->whereHas('plan', fn ($q) => $q->where('type', 'monthly')->orWhere('type', 'weekly'));
        }

        $count = 0;
        $query->chunk(100, function ($accounts) use (&$count) {
            foreach ($accounts as $account) {
                DB::beginTransaction();
                try {
                    $exists = Invoice::where('radius_account_id', $account->id)
                        ->where('plan_id', $account->plan_id)
                        ->whereMonth('issue_date', now()->month)
                        ->whereYear('issue_date', now()->year)
                        ->exists();

                    if ($exists) {
                        DB::rollBack();
                        continue;
                    }

                    $price = $account->plan->price;
                    $tax = $price * 0.15;
                    $total = $price + $tax;

                    Invoice::create([
                        'invoice_number' => 'INV-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6)),
                        'radius_account_id' => $account->id,
                        'plan_id' => $account->plan_id,
                        'amount' => $price,
                        'tax' => $tax,
                        'total' => $total,
                        'paid_amount' => 0,
                        'status' => 'pending',
                        'issue_date' => now(),
                        'due_date' => now()->addDays(30),
                    ]);

                    $count++;
                    DB::commit();
                } catch (\Exception $e) {
                    DB::rollBack();
                    $this->error("Failed for {$account->username}: {$e->getMessage()}");
                }
            }
        });

        $this->info("Generated {$count} invoices.");
        return 0;
    }
}
