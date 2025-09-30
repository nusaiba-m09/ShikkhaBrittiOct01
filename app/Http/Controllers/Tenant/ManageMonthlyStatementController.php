<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\ApprovedApplication;
use App\Models\Scholarship;
use App\Models\MonthlyStatement;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ManageMonthlyStatementController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $scholarships = Scholarship::all()->where('is_delete', 0);
        return view('tenant.manage_statements.manage_statement_index', [
            'scholarships' => $scholarships,
        ]);
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $scholarships = Scholarship::all();
        return view('tenant.manage_statements.manage_statement_create', [
            'scholarships' => $scholarships,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $this->validate($request, [
            'scholarship_id' => 'required',
            'month_year' => 'required',
        ]);

        $approved_applications = ApprovedApplication::where('scholarship_id', $request->scholarship_id)->get();

        if ($approved_applications) {
            foreach ($approved_applications as $approved_application) {
                try {
                    // Get account type for charging calculation
                    $account = DB::table('accounts')->where('id', $approved_application->account_id)->first();
                    $accountType = $account ? $account->account_type : 'BANK';
                    
                    // Calculate charges based on account type
                    $charges = \App\Services\ChargingService::calculateCharges(
                        $accountType, 
                        $approved_application->approved_amount
                    );
                    
                    // Calculate grand total
                    $grandTotal = \App\Services\ChargingService::calculateGrandTotal(
                        $approved_application->approved_amount, 
                        $charges
                    );
                    
                    $statement = new MonthlyStatement();
                    $statement->student_id = $approved_application->student_id;
                    $statement->scholarship_id = $approved_application->scholarship_id;
                    $statement->approved_amount = $approved_application->approved_amount;
                    $statement->approval_cost = $approved_application->approval_cost;
                    $statement->charges = $charges;
                    $statement->grand_total = $grandTotal;
                    $statement->month_year = $request->month_year;
                    $statement->account_id = $approved_application->account_id;
                    $statement->save();
                } catch (\Exception $exception) {
                    // return "not SUCCESS";
                }
            }
        }

        return redirect()->back()->with('success', 'Statement generated successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($scholarship_id)
    {
        $statements = MonthlyStatement::where('scholarship_id', $scholarship_id)->orderBy('month_year', 'desc')->get();

        // dd($statements);
        return view('tenant.manage_statements.manage_statement_show', [
            'statements' => $statements,
        ]);
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($statement_id)
    {
        $statement = MonthlyStatement::find($statement_id);
        $payment_status = MonthlyStatement::payment_status;

        return view('tenant.manage_statements.manage_statement_edit', [
            'statement' => $statement,
            'payment_status' => $payment_status,
        ]);
    }


    public function details($statement_id)
    {
        $statement = MonthlyStatement::find($statement_id);

        // dd($statements);
        return view('tenant.manage_statements.manage_statement_details', [
            'statement' => $statement,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        // dd($request->all());
        $this->validate($request, [
            'approved_amount' => 'required',
            'approved_cost' => 'required',
            'payment_status' => 'required',
        ]);

        $statement = MonthlyStatement::find($request->statement_id);

        $statement->approved_amount = $request->approved_amount;
        $statement->approved_cost = $request->approved_cost;
        $statement->status = $request->payment_status;
        $statement->note = $request->note;
        $statement->save();

        return redirect()->route('manage_statement_show', $statement->scholarship_id)->with('success', 'Statement data Update Successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }


    public function search()
    {
        $scholarships = Scholarship::all()->where('is_delete', 0);
        return view('tenant.manage_statements.manage_statement_month_search', [
            'scholarships' => $scholarships,
        ]);
    }

    public function search_show(Request $request)
    {

        // dd($request->all());
        $this->validate($request, [
            'scholarship_id' => 'required',
            'month_year' => 'required',
            'office_rent' => 'nullable|numeric|min:0',
            'coordinator_salary' => 'nullable|numeric|min:0',
        ]);

        // Handle different date formats
        $monthYear = $request->month_year;
        
        // If it's in format "August-2025", convert to proper date
        if (preg_match('/^([A-Za-z]+)-(\d{4})$/', $monthYear, $matches)) {
            $month = $matches[1];
            $year = $matches[2];
            $monthNum = date('m', strtotime("1 $month 2000"));
            $monthYear = "$year-$monthNum-01";
        }
        
        // Build query based on selected scholarship (single or ALL)
        $statementsQuery = MonthlyStatement::with(['student', 'account', 'scholarship'])
            ->where(function($query) use ($monthYear) {
                $query->where('month_year', $monthYear)
                      ->orWhere('month_year', 'LIKE', substr($monthYear, 0, 7) . '%');
            });

        if ($request->scholarship_id !== 'ALL') {
            $statementsQuery->where('scholarship_id', $request->scholarship_id);
        }

        $statements = $statementsQuery
            ->orderBy('month_year', 'desc')
            ->get();
            
        // If no statements found, try a broader search for the month
        if ($statements->count() == 0) {
            $monthPattern = substr($monthYear, 0, 7); // Get YYYY-MM pattern
            $fallbackQuery = MonthlyStatement::with(['student', 'account', 'scholarship'])
                ->where('month_year', 'LIKE', $monthPattern . '%');

            if ($request->scholarship_id !== 'ALL') {
                $fallbackQuery->where('scholarship_id', $request->scholarship_id);
            }

            $statements = $fallbackQuery
                ->orderBy('month_year', 'desc')
                ->get();
        }

        // Calculate totals including optional additional costs
        $totalScholarshipAmount = $statements->sum('approved_amount');
        $totalCharges = $statements->sum('charges');
        $totalGrandTotal = $statements->sum('grand_total');
        
        // Add optional costs if provided
        $officeRent = $request->input('office_rent', 0) ?: 0;
        $coordinatorSalary = $request->input('coordinator_salary', 0) ?: 0;
        $additionalCosts = $officeRent + $coordinatorSalary;
        
        $finalTotal = $totalGrandTotal + $additionalCosts;

        // Debug: Log the query and results
        \Log::info('Monthly Statement Search', [
            'scholarship_id' => $request->scholarship_id,
            'month_year' => $request->month_year,
            'statements_count' => $statements->count(),
            'office_rent' => $officeRent,
            'coordinator_salary' => $coordinatorSalary,
            'additional_costs' => $additionalCosts,
            'final_total' => $finalTotal
        ]);

        return view('tenant.manage_statements.manage_statement_month_show', [
            'statements' => $statements,
            'month_year' => $request->month_year,
            'scholarship_id' => $request->scholarship_id,
            'office_rent' => $officeRent,
            'coordinator_salary' => $coordinatorSalary,
            'additional_costs' => $additionalCosts,
            'total_scholarship_amount' => $totalScholarshipAmount,
            'total_charges' => $totalCharges,
            'total_grand_total' => $totalGrandTotal,
            'final_total' => $finalTotal,
        ]);
    }

    public function payment_status_change(Request $request)
    {
        // dd($request->all());
        $this->validate($request, [
            'scholarship_id_u' => 'required',
            'month_year_u' => 'required',
        ]);

        $statements = MonthlyStatement::where('scholarship_id', $request->scholarship_id_u)->where('month_year', $request->month_year_u)->orderBy('month_year', 'desc')->get();

        if ($statements) {
            foreach ($statements as $statement) {
                try {
                    $statement = MonthlyStatement::find($statement->id);
                    $statement->status = "PAID";
                    $statement->save();
                } catch (\Exception $exception) {
                    // return "not SUCCESS";
                }
            }
        }

        return view('tenant.manage_statements.manage_statement_month_show', [
            'statements' => $statements,
            'month_year' => $request->month_year,
        ])->with('success', 'Payment Status updated successfully');
    }


    public function date_range_search(Request $request){

        $scholarship_id = $request->input('scholarship_id');

        $fromDate = $request->input('fromDate');
        $toDate = $request->input('toDate');
       
        $query = DB::table('monthly_statements')->select()
            ->where('month_year', '>=', $fromDate)
            ->where('month_year', '<=', $toDate)
            ->get();

        // $query = DB::select("SELECT * FROM monthly_statements WHERE month_year BETWEEN '$fromDate' AND '$toDate'");

        // dd($query);
        
        
       
        // $mentors = Mentor::with('mentor_active_account', 'user')->get();
        $statements = MonthlyStatement::where('month_year', '>=',  $fromDate)->where('month_year','<=',  $toDate)->get();
        return view('tenant.manage_statements.manage_statement_show', compact('statements',  'query'));
    
    }

    /**
     * Generate consolidated monthly bill for all scholarships
     */
    public function generateConsolidatedBill(Request $request)
    {
        $this->validate($request, [
            'month_year' => 'required',
        ]);

        $monthYear = $request->month_year;
        
        // Handle different date formats
        if (preg_match('/^([A-Za-z]+)-(\d{4})$/', $monthYear, $matches)) {
            $month = $matches[1];
            $year = $matches[2];
            $monthNum = date('m', strtotime("1 $month 2000"));
            $monthYear = "$year-$monthNum-01";
        }

        // Get all monthly statements for the specified month
        $statements = MonthlyStatement::with(['student', 'account', 'scholarship'])
            ->where('month_year', 'LIKE', substr($monthYear, 0, 7) . '%')
            ->get();

        // Sort statements by scholarship_id and then by student name in PHP
        $statements = $statements->sortBy(function($statement) {
            return $statement->scholarship_id . '-' . ($statement->student ? $statement->student->name : '');
        });

        // Group statements by scholarship
        $groupedStatements = $statements->groupBy('scholarship_id');
        
        // Calculate totals
        $totalScholarshipAmount = $statements->sum('approved_amount');
        $totalCharges = $statements->sum('charges');
        $totalGrandTotal = $statements->sum('grand_total');
        
        // Get scholarship details
        $scholarships = Scholarship::whereIn('id', $groupedStatements->keys())->get()->keyBy('id');

        // Format month for display
        $displayMonth = date('F Y', strtotime($monthYear));

        return view('tenant.manage_statements.consolidated_bill', compact(
            'statements',
            'groupedStatements', 
            'scholarships',
            'totalScholarshipAmount',
            'totalCharges',
            'totalGrandTotal',
            'displayMonth',
            'monthYear'
        ));
    }

    /**
     * Show the form for generating consolidated bills
     */
    public function showConsolidatedBillForm()
    {
        return view('tenant.manage_statements.consolidated_bill_form');
    }

    /**
     * Show HTML2PDF template for monthly statements
     */
    public function showHTML2PDF(Request $request)
    {
        // Get parameters from either POST or GET
        $scholarshipId = $request->input('scholarship_id');
        $monthYear = $request->input('month_year');
        $officeRent = $request->input('office_rent', 0);
        $coordinatorSalary = $request->input('coordinator_salary', 0);
        
        // Basic validation
        if (!$scholarshipId || !$monthYear) {
            return back()->with('error', 'Missing required parameters for HTML2PDF generation');
        }

        // Handle different date formats
        if (preg_match('/^([A-Za-z]+)-(\d{4})$/', $monthYear, $matches)) {
            $month = $matches[1];
            $year = $matches[2];
            $monthNum = date('m', strtotime("1 $month $year"));
            $monthYear = "$year-$monthNum-01";
        }

        // Build query to get ALL statements for the month (not filtered by scholarship)
        $statementsQuery = MonthlyStatement::with(['student', 'account', 'scholarship', 'student.coordinator' => function($query) {
            $query->withoutGlobalScopes();
        }]);

        // Fix the date filtering - use more flexible date matching
        $yearMonth = substr($monthYear, 0, 7); // Get YYYY-MM part
        $statementsQuery->where(function($query) use ($monthYear, $yearMonth) {
            $query->where('month_year', $monthYear)
                  ->orWhere('month_year', 'like', $yearMonth . '%')
                  ->orWhere('month_year', 'like', '%' . $yearMonth . '%');
        });

        if ($scholarshipId !== 'ALL') {
            $statementsQuery->where('scholarship_id', $scholarshipId);
        }

        $statements = $statementsQuery
            ->orderBy('id', 'asc')
            ->get();

        // Group statements by payee (coordinator or Direct Transfer)
        $groupedStatements = $statements->groupBy(function($statement) {
            if ($statement->student && $statement->student->coordinator_id) {
                return $statement->student->coordinator->coordinator_name ?? 'Coordinator';
            }
            return 'Direct Transfer';
        });

        // Debug: Log the query results
        \Log::info('HTML2PDF Query Results', [
            'scholarship_id' => $scholarshipId,
            'month_year' => $monthYear,
            'year_month' => $yearMonth,
            'total_statements' => $statements->count(),
            'groups_count' => $groupedStatements->count(),
            'first_statement_date' => $statements->first()?->month_year ?? 'N/A',
            'last_statement_date' => $statements->last()?->month_year ?? 'N/A'
        ]);

        // Calculate totals
        $totalScholarshipAmount = $statements->sum('approved_amount');
        $totalCharges = $statements->sum('charges');
        $totalGrandTotal = $statements->sum('grand_total');
        $additionalCosts = $officeRent + $coordinatorSalary;
        $finalTotal = $totalGrandTotal + $additionalCosts;

        // Prepare data for view
        $data = [
            'statements' => $statements,
            'grouped_statements' => $groupedStatements,
            'month_year' => $monthYear,
            'office_rent' => $officeRent,
            'coordinator_salary' => $coordinatorSalary,
            'additional_costs' => $additionalCosts,
            'total_scholarship_amount' => $totalScholarshipAmount,
            'total_charges' => $totalCharges,
            'total_grand_total' => $totalGrandTotal,
            'final_total' => $finalTotal,
            'display_month' => (new \DateTime($monthYear))->format('F Y')
        ];

        return view('tenant.manage_statements.html2pdf_invoice', $data);
    }

    /**
     * Store bulk monthly statements for all scholarships
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function bulkStore(Request $request)
    {
        $this->validate($request, [
            'month_year' => 'required',
        ]);

        $scholarships = Scholarship::where('is_delete', 0)->get();
        $totalCreated = 0;
        $errors = [];

        foreach ($scholarships as $scholarship) {
            $approved_applications = ApprovedApplication::where('scholarship_id', $scholarship->id)->get();

            if ($approved_applications->count() > 0) {
                foreach ($approved_applications as $approved_application) {
                    try {
                        // Skip inactive students
                        $student = Student::find($approved_application->student_id);
                        if (!$student || $student->status !== 'ACTIVE') {
                            continue;
                        }

                        // Check if statement already exists for this student and month
                        $existingStatement = MonthlyStatement::where('student_id', $approved_application->student_id)
                            ->where('scholarship_id', $approved_application->scholarship_id)
                            ->where('month_year', $request->month_year)
                            ->first();

                        if ($existingStatement) {
                            continue; // Skip if already exists
                        }

                        // Get account type for charging calculation
                        $account = DB::table('accounts')->where('id', $approved_application->account_id)->first();
                        $accountType = $account ? $account->account_type : 'BANK';
                        
                        // Calculate charges based on account type
                        $charges = \App\Services\ChargingService::calculateCharges(
                            $accountType, 
                            $approved_application->approved_amount
                        );
                        
                        // Calculate grand total
                        $grandTotal = \App\Services\ChargingService::calculateGrandTotal(
                            $approved_application->approved_amount, 
                            $charges
                        );
                        
                        $statement = new MonthlyStatement();
                        $statement->student_id = $approved_application->student_id;
                        $statement->scholarship_id = $approved_application->scholarship_id;
                        $statement->approved_amount = $approved_application->approved_amount;
                        $statement->approval_cost = $approved_application->approval_cost;
                        $statement->charges = $charges;
                        $statement->grand_total = $grandTotal;
                        $statement->month_year = $request->month_year;
                        $statement->account_id = $approved_application->account_id;
                        $statement->save();
                        
                        $totalCreated++;
                    } catch (\Exception $exception) {
                        $errors[] = "Error for student ID {$approved_application->student_id}: " . $exception->getMessage();
                    }
                }
            }
        }

        if (count($errors) > 0) {
            return redirect()->back()->with('warning', "Bulk statement generation completed with {$totalCreated} statements created. Some errors occurred: " . implode(', ', array_slice($errors, 0, 5)));
        }

        return redirect()->back()->with('success', "Bulk statement generation completed successfully! {$totalCreated} statements created for all scholarships.");
    }

    /**
     * Delete a monthly statement
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function delete(Request $request)
    {
        $this->validate($request, [
            'statement_id' => 'required',
        ]);

        try {
            $statement = MonthlyStatement::findOrFail($request->statement_id);
            
            // Store statement details for success message
            $studentName = $statement->student->name;
            $monthYear = $statement->month_year;
            
            // Delete the statement
            $statement->delete();
            
            return redirect()->back()->with('success', "Statement for {$studentName} ({$monthYear}) deleted successfully!");
        } catch (\Exception $exception) {
            return redirect()->back()->with('error', 'Failed to delete statement: ' . $exception->getMessage());
        }
    }

    /**
     * Bulk delete monthly statements for a given month and scholarship
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function bulkDelete(Request $request)
    {
        $this->validate($request, [
            'month_year' => 'required',
            'scholarship_id' => 'required',
        ]);

        try {
            $monthYear = $request->month_year;
            $scholarshipId = $request->scholarship_id;
            
            // Build the query based on whether it's ALL scholarships or a specific one
            $query = MonthlyStatement::where('month_year', $monthYear);
            
            if ($scholarshipId !== 'ALL') {
                $query->where('scholarship_id', $scholarshipId);
            }
            
            // Get count before deletion for success message
            $count = $query->count();
            
            if ($count == 0) {
                return redirect()->back()->with('warning', 'No statements found to delete for the selected criteria.');
            }
            
            // Delete the statements
            $query->delete();
            
            $monthYearFormatted = (new \DateTime($monthYear))->format('F Y');
            $scholarshipText = $scholarshipId === 'ALL' ? 'ALL scholarships' : 'the selected scholarship';
            
            return redirect()->route('manage_statement_search')
                ->with('success', "Successfully deleted {$count} statements for {$monthYearFormatted} ({$scholarshipText})!");
        } catch (\Exception $exception) {
            return redirect()->back()->with('error', 'Failed to bulk delete statements: ' . $exception->getMessage());
        }
    }
}
