<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class BillingConfigurationController extends Controller
{
    /**
     * Display billing configurations
     */
    public function index()
    {
        $configurations = DB::table('billing_configurations')
            ->where('is_active', true)
            ->orderBy('config_key')
            ->get();

        return view('admin.billing.configurations', compact('configurations'));
    }

    /**
     * Update billing configurations
     */
    public function update(Request $request)
    {
        $request->validate([
            'office_rent_monthly' => 'required|numeric|min:0',
            'coordinator_salary_monthly' => 'required|numeric|min:0'
        ]);

        // Update office rent
        DB::table('billing_configurations')
            ->where('config_key', 'office_rent_monthly')
            ->update([
                'config_value' => $request->office_rent_monthly,
                'updated_by' => Auth::id(),
                'updated_at' => now()
            ]);

        // Update coordinator salary
        DB::table('billing_configurations')
            ->where('config_key', 'coordinator_salary_monthly')
            ->update([
                'config_value' => $request->coordinator_salary_monthly,
                'updated_by' => Auth::id(),
                'updated_at' => now()
            ]);

        return redirect()->route('billing.configurations')
            ->with('success', 'Billing configurations updated successfully');
    }

    /**
     * Get billing configuration value
     */
    public static function getConfigValue($key)
    {
        return DB::table('billing_configurations')
            ->where('config_key', $key)
            ->where('is_active', true)
            ->value('config_value') ?? 0;
    }
}
