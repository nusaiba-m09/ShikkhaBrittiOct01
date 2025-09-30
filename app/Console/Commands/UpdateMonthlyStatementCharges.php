<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\ChargingService;
use Illuminate\Support\Facades\DB;

class UpdateMonthlyStatementCharges extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'statements:update-charges {--force : Force update even if charges exist}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update monthly statements with charges and grand totals based on account types';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Starting monthly statement charges update...');
        
        $force = $this->option('force');
        
        // Get statements that need updating
        $query = DB::table('monthly_statements as ms')
            ->join('accounts as a', 'ms.account_id', '=', 'a.id')
            ->select([
                'ms.id',
                'ms.approved_amount',
                'a.account_type'
            ]);
            
        if (!$force) {
            $query->whereNull('ms.charges')
                  ->orWhere('ms.charges', 0);
        }
        
        $statements = $query->get();
        
        if ($statements->isEmpty()) {
            $this->info('No statements need updating.');
            return 0;
        }
        
        $this->info("Found {$statements->count()} statements to update.");
        
        $bar = $this->output->createProgressBar($statements->count());
        $bar->start();
        
        $updatedCount = 0;
        $errorCount = 0;
        
        foreach ($statements as $statement) {
            try {
                $charges = ChargingService::calculateCharges(
                    $statement->account_type, 
                    $statement->approved_amount
                );
                
                $grandTotal = ChargingService::calculateGrandTotal(
                    $statement->approved_amount, 
                    $charges
                );
                
                DB::table('monthly_statements')
                    ->where('id', $statement->id)
                    ->update([
                        'charges' => $charges,
                        'grand_total' => $grandTotal,
                        'updated_at' => now()
                    ]);
                
                $updatedCount++;
            } catch (\Exception $e) {
                $errorCount++;
                $this->error("Error updating statement ID {$statement->id}: " . $e->getMessage());
            }
            
            $bar->advance();
        }
        
        $bar->finish();
        $this->newLine();
        
        $this->info("Update completed!");
        $this->info("Successfully updated: {$updatedCount} statements");
        
        if ($errorCount > 0) {
            $this->warn("Errors encountered: {$errorCount} statements");
        }
        
        // Show summary
        $this->newLine();
        $this->info('Summary by account type:');
        
        $summary = DB::table('monthly_statements as ms')
            ->join('accounts as a', 'ms.account_id', '=', 'a.id')
            ->select([
                'a.account_type',
                DB::raw('COUNT(*) as total_statements'),
                DB::raw('SUM(ms.charges) as total_charges'),
                DB::raw('SUM(ms.grand_total) as total_grand_total')
            ])
            ->groupBy('a.account_type')
            ->get();
        
        foreach ($summary as $item) {
            $chargePercentage = ChargingService::getChargePercentage($item->account_type);
            $this->line("  {$item->account_type} ({$chargePercentage}): {$item->total_statements} statements, Total Charges: {$item->total_charges} BDT, Grand Total: {$item->total_grand_total} BDT");
        }
        
        return 0;
    }
}


