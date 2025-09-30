<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CreateMonthlyStatementsForAllStudents extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'statements:create-for-all-students {--month= : Specific month in Y-m format (e.g., 2025-08)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create monthly statements for ALL students with approved applications who don\'t have statements for the specified month';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $month = $this->option('month') ?: now()->format('Y-m');
        $monthYear = $month . '-01';
        
        $this->info("Creating monthly statements for month: {$month}");

        // Get all students with approved applications
        $approvedStudents = DB::table('approved_applications')
            ->select('student_id', 'scholarship_id', 'approved_amount', 'approval_cost', 'account_id')
            ->get();

        $this->info("Found " . $approvedStudents->count() . " students with approved applications");

        $created = 0;
        $skipped = 0;
        $errors = 0;

        foreach ($approvedStudents as $student) {
            // Check if monthly statement already exists for this month
            $existingStatement = DB::table('monthly_statements')
                ->where('student_id', $student->student_id)
                ->where('month_year', $monthYear)
                ->first();

            if ($existingStatement) {
                $this->line("Skipping student ID {$student->student_id} - statement already exists");
                $skipped++;
                continue;
            }

            // Get account type to calculate charges
            $account = DB::table('accounts')
                ->where('id', $student->account_id)
                ->first();

            $charges = 0;
            if ($account && in_array(strtolower($account->account_type), ['bkash', 'nagad', 'rocket', 'upay'])) {
                $charges = $student->approved_amount * 0.02; // 2% charge for mobile money
            }

            $grandTotal = $student->approved_amount + $charges;

            // Get next available ID
            $nextId = DB::table('monthly_statements')->max('id') + 1;

            try {
                DB::table('monthly_statements')->insert([
                    'id' => $nextId,
                    'student_id' => $student->student_id,
                    'scholarship_id' => $student->scholarship_id,
                    'approved_amount' => $student->approved_amount,
                    'approval_cost' => $student->approval_cost ?? 0,
                    'charges' => $charges,
                    'grand_total' => $grandTotal,
                    'month_year' => $monthYear,
                    'note' => 'Auto-generated for all approved students',
                    'account_id' => $student->account_id,
                    'status' => 'PENDING',
                    'created_at' => now(),
                    'updated_at' => now()
                ]);

                $this->info("Created monthly statement for student ID {$student->student_id} - Amount: {$student->approved_amount}, Charges: {$charges}, Total: {$grandTotal}");
                $created++;
            } catch (\Exception $e) {
                $this->error("Failed to create statement for student ID {$student->student_id}: " . $e->getMessage());
                $errors++;
            }
        }

        $this->info("\nSummary:");
        $this->info("Created: {$created} monthly statements");
        $this->info("Skipped: {$skipped} (already existed)");
        $this->info("Errors: {$errors}");
        $this->info("Total processed: " . ($created + $skipped + $errors));

        return 0;
    }
}
