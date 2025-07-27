<?php

namespace App\Http\Controllers;

use App\Models\Mentor;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\BillingConfigurationController;

class EnhancedBillingController extends Controller
{
    /**
     * Display enhanced billing dashboard
     */
    public function index()
    {
        // Get current month bills
        $currentMonth = now()->startOfMonth();
        
        $bills = DB::table('enhanced_monthly_bills as emb')
            ->join('mentors as m', 'emb.mentor_id', '=', 'm.id')
            ->join('users as u', 'm.user_id', '=', 'u.id')
            ->select([
                'emb.*',
                'u.name as mentor_name',
                'u.email as mentor_email'
            ])
            ->orderBy('emb.bill_month', 'desc')
            ->paginate(20);

        // Get billing summary
        $summary = [
            'total_bills' => DB::table('enhanced_monthly_bills')->count(),
            'current_month_bills' => DB::table('enhanced_monthly_bills')
                ->where('bill_month', $currentMonth)
                ->count(),
            'pending_payments' => DB::table('enhanced_monthly_bills')
                ->where('status', 'GENERATED')
                ->count(),
            'total_amount' => DB::table('enhanced_monthly_bills')
                ->where('bill_month', $currentMonth)
                ->sum('total_bill_amount')
        ];

        return view('admin.billing.enhanced_index', compact('bills', 'summary'));
    }

    /**
     * Generate monthly bills for all mentors
     */
    public function generate(Request $request)
    {
        $request->validate([
            'bill_month' => 'required|date_format:Y-m',
        ]);

        $billMonth = $request->bill_month . '-01'; // First day of the month
        $billDate = \Carbon\Carbon::parse($billMonth);

        // Check if bills already exist for this month
        $existingBills = DB::table('enhanced_monthly_bills')
            ->where('bill_month', $billDate)
            ->count();

        if ($existingBills > 0) {
            return redirect()->route('enhanced.billing.index')
                ->with('error', 'Bills for this month already exist.');
        }

        // Get all mentors with their students
        $mentors = Mentor::with(['user'])->get();
        $generatedBills = 0;

        foreach ($mentors as $mentor) {
            $billData = $this->calculateMentorBill($mentor, $billDate);
            
            if ($billData['student_count'] > 0) {
                DB::table('enhanced_monthly_bills')->insert([
                    'bill_month' => $billDate,
                    'mentor_id' => $mentor->id,
                    'total_scholarship_amount' => $billData['scholarship_amount'],
                    'office_rent_allocated' => $billData['office_rent'],
                    'coordinator_salary_allocated' => $billData['coordinator_salary'],
                    'total_bill_amount' => $billData['total_amount'],
                    'student_count' => $billData['student_count'],
                    'generated_by' => Auth::id(),
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
                $generatedBills++;
            }
        }

        return redirect()->route('enhanced.billing.index')
            ->with('success', "Generated $generatedBills bills for " . $billDate->format('F Y'));
    }

    /**
     * Calculate bill for a specific mentor
     */
    private function calculateMentorBill($mentor, $billDate)
    {
        // Get students for this mentor for the billing month
        $students = DB::table('scholarship_student as ss')
            ->join('students as st', 'ss.student_id', '=', 'st.id')
            ->join('scholarships as sch', 'ss.scholarship_id', '=', 'sch.id')
            ->where('ss.mentor_id', $mentor->id)
            ->where('ss.is_approve', 1)
            ->where('st.scholarship_status', 'ACTIVE')
            ->select([
                'st.id as student_id',
                'st.name as student_name',
                'sch.amount as scholarship_amount'
            ])
            ->get();

        $scholarshipAmount = $students->sum('scholarship_amount');
        $studentCount = $students->count();

        // Get total number of active students across all mentors for proportional allocation
        $totalActiveStudents = DB::table('scholarship_student as ss')
            ->join('students as st', 'ss.student_id', '=', 'st.id')
            ->where('ss.is_approve', 1)
            ->where('st.scholarship_status', 'ACTIVE')
            ->count();

        // Calculate proportional allocation of fixed costs
        $officeRent = BillingConfigurationController::getConfigValue('office_rent_monthly');
        $coordinatorSalary = BillingConfigurationController::getConfigValue('coordinator_salary_monthly');

        $officeRentAllocation = 0;
        $coordinatorSalaryAllocation = 0;

        if ($totalActiveStudents > 0 && $studentCount > 0) {
            $proportion = $studentCount / $totalActiveStudents;
            $officeRentAllocation = $officeRent * $proportion;
            $coordinatorSalaryAllocation = $coordinatorSalary * $proportion;
        }

        $totalAmount = $scholarshipAmount + $officeRentAllocation + $coordinatorSalaryAllocation;

        return [
            'scholarship_amount' => $scholarshipAmount,
            'office_rent' => $officeRentAllocation,
            'coordinator_salary' => $coordinatorSalaryAllocation,
            'total_amount' => $totalAmount,
            'student_count' => $studentCount,
            'students' => $students
        ];
    }

    /**
     * Show bill details
     */
    public function show($id)
    {
        $bill = DB::table('enhanced_monthly_bills as emb')
            ->join('mentors as m', 'emb.mentor_id', '=', 'm.id')
            ->join('users as u', 'm.user_id', '=', 'u.id')
            ->join('users as gen', 'emb.generated_by', '=', 'gen.id')
            ->select([
                'emb.*',
                'u.name as mentor_name',
                'u.email as mentor_email',
                'u.phone as mentor_phone',
                'gen.name as generated_by_name'
            ])
            ->where('emb.id', $id)
            ->first();

        if (!$bill) {
            return redirect()->route('enhanced.billing.index')
                ->with('error', 'Bill not found.');
        }

        // Get students for this bill
        $students = DB::table('scholarship_student as ss')
            ->join('students as st', 'ss.student_id', '=', 'st.id')
            ->join('scholarships as sch', 'ss.scholarship_id', '=', 'sch.id')
            ->where('ss.mentor_id', $bill->mentor_id)
            ->where('ss.is_approve', 1)
            ->select([
                'st.name as student_name',
                'st.phone as student_phone',
                'sch.scholarship_title',
                'sch.amount as scholarship_amount'
            ])
            ->get();

        return view('admin.billing.bill_details', compact('bill', 'students'));
    }

    /**
     * Update bill status
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:GENERATED,SENT,PAID',
            'notes' => 'nullable|string'
        ]);

        DB::table('enhanced_monthly_bills')
            ->where('id', $id)
            ->update([
                'status' => $request->status,
                'notes' => $request->notes,
                'updated_at' => now()
            ]);

        return redirect()->route('enhanced.billing.show', $id)
            ->with('success', 'Bill status updated successfully.');
    }
}
