<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CreateMonthlyStatementsForRenewals extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'renewals:create-monthly-statements {--month= : Specific month in Y-m format (e.g., 2025-08)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create monthly statements for approved renewals that don\'t have statements for the specified month';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $month = $this->option('month') ?: now()->format('Y-m');
        $monthYear = $month . '-01';
        
        $this->info("Creating monthly statements for month: {$month}");

        // Get all approved renewals
        $approvedRenewals = DB::table('scholarship_renewals')
            ->where('status', 'APPROVED')
            ->get();

        $this->info("Found " . $approvedRenewals->count() . " approved renewals");

        $created = 0;
        $skipped = 0;

        foreach ($approvedRenewals as $renewal) {
            // Check if monthly statement already exists for this month
            $existingStatement = DB::table('monthly_statements')
                ->where('student_id', $renewal->student_id)
                ->where('month_year', $monthYear)
                ->first();

            if ($existingStatement) {
                $this->line("Skipping student ID {$renewal->student_id} - statement already exists");
                $skipped++;
                continue;
            }

            // Get approved application details
            $approvedApp = DB::table('approved_applications')
                ->where('student_id', $renewal->student_id)
                ->first();

            if (!$approvedApp) {
                $this->error("No approved application found for student ID {$renewal->student_id}");
                continue;
            }

            // Get account type to calculate charges
            $account = DB::table('accounts')
                ->where('id', $approvedApp->account_id)
                ->first();

            $charges = 0;
            if ($account && in_array(strtolower($account->account_type), ['bkash', 'nagad', 'rocket', 'upay'])) {
                $charges = $approvedApp->approved_amount * 0.02; // 2% charge for mobile money
            }

            $grandTotal = $approvedApp->approved_amount + $charges;

            // Get next available ID
            $nextId = DB::table('monthly_statements')->max('id') + 1;

            try {
                DB::table('monthly_statements')->insert([
                    'id' => $nextId,
                    'student_id' => $renewal->student_id,
                    'scholarship_id' => $approvedApp->scholarship_id,
                    'approved_amount' => $approvedApp->approved_amount,
                    'approval_cost' => $approvedApp->approval_cost ?? 0,
                    'charges' => $charges,
                    'grand_total' => $grandTotal,
                    'month_year' => $monthYear,
                    'note' => 'Auto-generated from approved renewal',
                    'account_id' => $approvedApp->account_id,
                    'status' => 'PENDING',
                    'created_at' => now(),
                    'updated_at' => now()
                ]);

                $this->info("Created monthly statement for student ID {$renewal->student_id} - Amount: {$approvedApp->approved_amount}, Charges: {$charges}, Total: {$grandTotal}");
                $created++;
            } catch (\Exception $e) {
                $this->error("Failed to create statement for student ID {$renewal->student_id}: " . $e->getMessage());
            }
        }

        $this->info("\nSummary:");
        $this->info("Created: {$created} monthly statements");
        $this->info("Skipped: {$skipped} (already existed)");
        $this->info("Total processed: " . ($created + $skipped));

        return 0;
    }
}
