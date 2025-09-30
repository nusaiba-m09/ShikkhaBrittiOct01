<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\YearlyStatement;
use App\Models\MonthlyStatement;
use App\Models\Scholarship;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class YearlyStatementController extends Controller
{
    /**
     * Display a listing of yearly statements
     */
    public function index()
    {
        $yearlyStatements = YearlyStatement::orderBy('year', 'desc')->get();
        
        return view('tenant.yearly_statements.index', compact('yearlyStatements'));
    }

    /**
     * Show the form for creating a new yearly statement
     */
    public function create()
    {
        $availableYears = $this->getAvailableYears();
        
        return view('tenant.yearly_statements.create', compact('availableYears'));
    }

    /**
     * Store a newly created yearly statement
     */
    public function store(Request $request)
    {
        $request->validate([
            'year' => 'required|integer|min:2020|max:' . (date('Y') + 1),
            'notes' => 'nullable|string|max:1000'
        ]);

        // Check if yearly statement already exists for this year
        $existingStatement = YearlyStatement::where('year', $request->year)->first();
        if ($existingStatement) {
            return redirect()->back()->with('error', 'Yearly statement for ' . $request->year . ' already exists.');
        }

        // Check if there are monthly statements for this year
        $monthlyCount = MonthlyStatement::whereYear('month_year', $request->year)->count();
        if ($monthlyCount == 0) {
            return redirect()->back()->with('error', 'No monthly statements found for year ' . $request->year . '. Please create monthly statements first.');
        }

        try {
            $yearlyStatement = YearlyStatement::create([
                'year' => $request->year,
                'notes' => $request->notes,
                'status' => YearlyStatement::STATUS_DRAFT
            ]);

            // Generate data from monthly statements
            $yearlyStatement->generateFromMonthlyData();

            return redirect()->route('yearly_statements.show', $yearlyStatement->id)
                ->with('success', 'Yearly statement for ' . $request->year . ' created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to create yearly statement: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified yearly statement
     */
    public function show($id)
    {
        $yearlyStatement = YearlyStatement::findOrFail($id);
        
        // Get detailed monthly data for display
        $monthlyData = MonthlyStatement::whereYear('month_year', $yearlyStatement->year)
            ->with(['student', 'scholarship'])
            ->orderBy('month_year')
            ->get()
            ->groupBy(function($statement) {
                return date('F', strtotime($statement->month_year));
            });

        return view('tenant.yearly_statements.show', compact('yearlyStatement', 'monthlyData'));
    }

    /**
     * Show the form for editing the specified yearly statement
     */
    public function edit($id)
    {
        $yearlyStatement = YearlyStatement::findOrFail($id);
        
        if ($yearlyStatement->status === YearlyStatement::STATUS_FINALIZED) {
            return redirect()->back()->with('error', 'Cannot edit finalized yearly statement.');
        }

        return view('tenant.yearly_statements.edit', compact('yearlyStatement'));
    }

    /**
     * Update the specified yearly statement
     */
    public function update(Request $request, $id)
    {
        $yearlyStatement = YearlyStatement::findOrFail($id);
        
        if ($yearlyStatement->status === YearlyStatement::STATUS_FINALIZED) {
            return redirect()->back()->with('error', 'Cannot update finalized yearly statement.');
        }

        $request->validate([
            'notes' => 'nullable|string|max:1000',
            'status' => 'required|in:' . implode(',', array_keys(YearlyStatement::getStatuses()))
        ]);

        $yearlyStatement->update([
            'notes' => $request->notes,
            'status' => $request->status
        ]);

        return redirect()->route('yearly_statements.show', $yearlyStatement->id)
            ->with('success', 'Yearly statement updated successfully.');
    }

    /**
     * Regenerate yearly statement data from monthly statements
     */
    public function regenerate($id)
    {
        $yearlyStatement = YearlyStatement::findOrFail($id);
        
        if ($yearlyStatement->status === YearlyStatement::STATUS_FINALIZED) {
            return redirect()->back()->with('error', 'Cannot regenerate finalized yearly statement.');
        }

        try {
            $yearlyStatement->generateFromMonthlyData();
            
            return redirect()->back()->with('success', 'Yearly statement data regenerated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to regenerate yearly statement: ' . $e->getMessage());
        }
    }

    /**
     * Delete the specified yearly statement
     */
    public function destroy($id)
    {
        $yearlyStatement = YearlyStatement::findOrFail($id);
        
        if ($yearlyStatement->status === YearlyStatement::STATUS_FINALIZED) {
            return redirect()->back()->with('error', 'Cannot delete finalized yearly statement.');
        }

        $yearlyStatement->delete();

        return redirect()->route('yearly_statements.index')
            ->with('success', 'Yearly statement deleted successfully.');
    }

    /**
     * Export yearly statement as PDF
     */
    public function export($id)
    {
        $yearlyStatement = YearlyStatement::findOrFail($id);
        
        // Get detailed monthly data for export
        $monthlyData = MonthlyStatement::whereYear('month_year', $yearlyStatement->year)
            ->with(['student', 'scholarship'])
            ->orderBy('month_year')
            ->get()
            ->groupBy(function($statement) {
                return date('F', strtotime($statement->month_year));
            });

        return view('tenant.yearly_statements.export', compact('yearlyStatement', 'monthlyData'));
    }

    /**
     * Get available years that have monthly statements
     */
    private function getAvailableYears()
    {
        $years = MonthlyStatement::selectRaw('YEAR(month_year) as year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->toArray();

        // Add current year if not present
        $currentYear = date('Y');
        if (!in_array($currentYear, $years)) {
            $years[] = $currentYear;
        }

        return array_reverse($years);
    }

    /**
     * Get yearly statement statistics
     */
    public function statistics()
    {
        $statistics = [];
        
        // Get yearly totals
        $yearlyTotals = YearlyStatement::selectRaw('
            year,
            SUM(total_amount) as total_amount,
            SUM(total_charges) as total_charges,
            SUM(total_grand_total) as total_grand_total,
            SUM(total_students) as total_students,
            SUM(total_statements) as total_statements
        ')
        ->groupBy('year')
        ->orderBy('year', 'desc')
        ->get();

        // Get scholarship breakdown for all years
        $scholarshipBreakdown = DB::table('yearly_statements')
            ->selectRaw('
                JSON_UNQUOTE(JSON_EXTRACT(scholarship_breakdown, "$.*.scholarship_name")) as scholarship_names,
                JSON_UNQUOTE(JSON_EXTRACT(scholarship_breakdown, "$.*.amount")) as amounts,
                JSON_UNQUOTE(JSON_EXTRACT(scholarship_breakdown, "$.*.students")) as students
            ')
            ->get();

        return view('tenant.yearly_statements.statistics', compact('yearlyTotals', 'scholarshipBreakdown'));
    }
}
