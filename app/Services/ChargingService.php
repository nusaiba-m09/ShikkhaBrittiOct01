<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class ChargingService
{
    /**
     * Calculate charges based on account type
     */
    public static function calculateCharges($accountType, $scholarshipAmount)
    {
        $charges = 0.00;
        
        // DBBL accounts now have 2% charges (per new requirement)
        if (strtoupper($accountType) === 'DBBL') {
            $charges = $scholarshipAmount * 0.02; // 2% charge
        }
        // BKASH, NAGAD, ROCKET, UPAY accounts have 2% charge
        elseif (in_array(strtoupper($accountType), ['BKASH', 'NAGAD', 'ROCKET', 'UPAY'])) {
            $charges = $scholarshipAmount * 0.02; // 2% charge
        }
        // BANK and DEFAULT accounts have 2% charge as well (per new rule)
        elseif (in_array(strtoupper($accountType), ['BANK', 'DEFAULT'])) {
            $charges = $scholarshipAmount * 0.02; // 2% charge
        }
        // Default to no charges for unknown account types
        else {
            $charges = 0.00;
        }
        
        return round($charges, 2);
    }
    
    /**
     * Calculate grand total (scholarship amount + charges)
     */
    public static function calculateGrandTotal($scholarshipAmount, $charges)
    {
        return round($scholarshipAmount + $charges, 2);
    }
    
    /**
     * Update monthly statements with charges and grand totals
     */
    public static function updateMonthlyStatementsCharges()
    {
        $statements = DB::table('monthly_statements as ms')
            ->join('accounts as a', 'ms.account_id', '=', 'a.id')
            ->select([
                'ms.id',
                'ms.approved_amount',
                'a.account_type'
            ])
            ->whereNull('ms.charges')
            ->orWhere('ms.charges', 0)
            ->get();
        
        foreach ($statements as $statement) {
            $charges = self::calculateCharges($statement->account_type, $statement->approved_amount);
            $grandTotal = self::calculateGrandTotal($statement->approved_amount, $charges);
            
            DB::table('monthly_statements')
                ->where('id', $statement->id)
                ->update([
                    'charges' => $charges,
                    'grand_total' => $grandTotal,
                    'updated_at' => now()
                ]);
        }
        
        return count($statements);
    }
    
    /**
     * Get account type display name
     */
    public static function getAccountTypeDisplayName($accountType)
    {
        $displayNames = [
            'DBBL' => 'DBBL Bank',
            'BKASH' => 'bKash',
            'NAGAD' => 'Nagad',
            'ROCKET' => 'Rocket',
            'UPAY' => 'Upay',
            'BANK' => 'Bank Transfer'
        ];
        
        return $displayNames[strtoupper($accountType)] ?? $accountType;
    }
    
    /**
     * Get charge percentage for account type
     */
    public static function getChargePercentage($accountType)
    {
        if (in_array(strtoupper($accountType), ['DBBL', 'BKASH', 'NAGAD', 'ROCKET', 'UPAY', 'BANK', 'DEFAULT'])) {
            return '2%';
        }

        return '0%';
    }
}


