<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ScholarshipAdjustment;
use App\Models\Student;
use App\Models\Scholarship;
use App\Models\ApprovedApplication;
use App\Models\MonthlyStatement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Services\ChargingService;

class ScholarshipAdjustmentController extends Controller
{
    /**
     * Display a listing of scholarship adjustments
     */
    public function index()
    {
        $adjustments = ScholarshipAdjustment::with(['student', 'scholarship', 'adjustedBy'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.scholarship_adjustments.index', compact('adjustments'));
    }

    /**
     * Show the form for creating a new adjustment
     */
    public function create(Request $request)
    {
        $students = Student::with(['user', 'approvedApplications.scholarship'])
            ->whereHas('approvedApplications')
            ->get();

        $scholarships = Scholarship::where('status', 'ACTIVE')->get();

        // Get pre-selected values from query parameters
        $selectedStudentId = $request->get('student_id');
        $selectedScholarshipId = $request->get('scholarship_id');
        
        // Get the selected student and scholarship data for pre-population
        $selectedStudent = null;
        $selectedScholarship = null;
        $originalAmount = null;
        
        if ($selectedStudentId && $selectedScholarshipId) {
            $selectedStudent = Student::with(['user', 'approvedApplications.scholarship'])
                ->find($selectedStudentId);
            
            $selectedScholarship = Scholarship::find($selectedScholarshipId);
            
            // Get the current approved amount for this student and scholarship
            if ($selectedStudent && $selectedScholarship) {
                $approvedApplication = ApprovedApplication::where('student_id', $selectedStudentId)
                    ->where('scholarship_id', $selectedScholarshipId)
                    ->first();
                
                if ($approvedApplication) {
                    $originalAmount = $approvedApplication->approved_amount;
                }
            }
        }

        return view('admin.scholarship_adjustments.create', compact(
            'students', 
            'scholarships', 
            'selectedStudentId', 
            'selectedScholarshipId', 
            'selectedStudent', 
            'selectedScholarship', 
            'originalAmount'
        ));
    }

    /**
     * Store a newly created adjustment
     */
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'scholarship_id' => 'required|exists:scholarships,id',
            'adjusted_amount' => 'required|numeric|min:0',
            'adjustment_reason' => 'required|string|max:1000'
        ]);

        // Check if student has this scholarship
        $approvedApplication = ApprovedApplication::where('student_id', $request->student_id)
            ->where('scholarship_id', $request->scholarship_id)
            ->first();

        if (!$approvedApplication) {
            return redirect()->back()
                ->with('error', 'This student does not have an approved application for the selected scholarship.')
                ->withInput();
        }

        $originalAmount = $approvedApplication->approved_amount;
        $adjustedAmount = $request->adjusted_amount;

        // Check if adjustment already exists
        $existingAdjustment = ScholarshipAdjustment::where('student_id', $request->student_id)
            ->where('scholarship_id', $request->scholarship_id)
            ->first();

        if ($existingAdjustment) {
            return redirect()->back()
                ->with('error', 'An adjustment already exists for this student and scholarship. Please edit the existing adjustment.')
                ->withInput();
        }

        // Create the adjustment
        $adjustment = ScholarshipAdjustment::create([
            'student_id' => $request->student_id,
            'scholarship_id' => $request->scholarship_id,
            'original_amount' => $originalAmount,
            'adjusted_amount' => $adjustedAmount,
            'adjustment_reason' => $request->adjustment_reason,
            'adjusted_by' => Auth::id(),
            'adjustment_date' => now()
        ]);

        // Update the approved application
        $approvedApplication->update([
            'approved_amount' => $adjustedAmount
        ]);

        // Update existing monthly statements for this student and scholarship
        $this->updateMonthlyStatements($request->student_id, $request->scholarship_id, $adjustedAmount);

        return redirect()->route('scholarship-adjustments.index')
            ->with('success', 'Scholarship amount adjusted successfully!');
    }

    /**
     * Show the specified adjustment
     */
    public function show(ScholarshipAdjustment $adjustment)
    {
        $adjustment->load(['student', 'scholarship', 'adjustedBy']);
        
        return view('admin.scholarship_adjustments.show', compact('adjustment'));
    }

    /**
     * Show the form for editing the specified adjustment
     */
    public function edit(ScholarshipAdjustment $adjustment)
    {
        $students = Student::with(['user', 'approvedApplications.scholarship'])
            ->whereHas('approvedApplications')
            ->get();

        $scholarships = Scholarship::where('status', 'ACTIVE')->get();

        return view('admin.scholarship_adjustments.edit', compact('adjustment', 'students', 'scholarships'));
    }

    /**
     * Update the specified adjustment
     */
    public function update(Request $request, ScholarshipAdjustment $adjustment)
    {
        $request->validate([
            'adjusted_amount' => 'required|numeric|min:0',
            'adjustment_reason' => 'required|string|max:1000'
        ]);

        $oldAdjustedAmount = $adjustment->adjusted_amount;
        $newAdjustedAmount = $request->adjusted_amount;

        // Update the adjustment
        $adjustment->update([
            'adjusted_amount' => $newAdjustedAmount,
            'adjustment_reason' => $request->adjustment_reason,
            'adjusted_by' => Auth::id(),
            'adjustment_date' => now()
        ]);

        // Update the approved application
        $approvedApplication = ApprovedApplication::where('student_id', $adjustment->student_id)
            ->where('scholarship_id', $adjustment->scholarship_id)
            ->first();

        if ($approvedApplication) {
            $approvedApplication->update([
                'approved_amount' => $newAdjustedAmount
            ]);
        }

        // Update existing monthly statements
        $this->updateMonthlyStatements($adjustment->student_id, $adjustment->scholarship_id, $newAdjustedAmount);

        return redirect()->route('scholarship-adjustments.index')
            ->with('success', 'Scholarship adjustment updated successfully!');
    }

    /**
     * Remove the specified adjustment
     */
    public function destroy(ScholarshipAdjustment $adjustment)
    {
        // Restore original amount
        $approvedApplication = ApprovedApplication::where('student_id', $adjustment->student_id)
            ->where('scholarship_id', $adjustment->scholarship_id)
            ->first();

        if ($approvedApplication) {
            $approvedApplication->update([
                'approved_amount' => $adjustment->original_amount
            ]);

            // Update monthly statements
            $this->updateMonthlyStatements($adjustment->student_id, $adjustment->scholarship_id, $adjustment->original_amount);
        }

        $adjustment->delete();

        return redirect()->route('scholarship-adjustments.index')
            ->with('success', 'Scholarship adjustment removed and original amount restored!');
    }

    /**
     * Update monthly statements for a student and scholarship
     */
    private function updateMonthlyStatements($studentId, $scholarshipId, $newAmount)
    {
        $statements = MonthlyStatement::where('student_id', $studentId)
            ->where('scholarship_id', $scholarshipId)
            ->get();

        foreach ($statements as $statement) {
            // Get account type for charging calculation
            $account = DB::table('accounts')->where('id', $statement->account_id)->first();
            $accountType = $account ? $account->account_type : 'BANK';
            
            // Calculate new charges based on new amount
            $charges = ChargingService::calculateCharges($accountType, $newAmount);
            
            // Calculate new grand total
            $grandTotal = ChargingService::calculateGrandTotal($newAmount, $charges);
            
            // Update the statement
            $statement->update([
                'approved_amount' => $newAmount,
                'charges' => $charges,
                'grand_total' => $grandTotal
            ]);
        }
    }

    /**
     * Get students for a specific scholarship
     */
    public function getStudentsForScholarship(Request $request)
    {
        $scholarshipId = $request->scholarship_id;
        
        $students = Student::with(['user', 'approvedApplications'])
            ->whereHas('approvedApplications', function($query) use ($scholarshipId) {
                $query->where('scholarship_id', $scholarshipId);
            })
            ->get()
            ->map(function($student) use ($scholarshipId) {
                $application = $student->approvedApplications->where('scholarship_id', $scholarshipId)->first();
                return [
                    'id' => $student->id,
                    'name' => $student->name,
                    'sid' => $student->sid,
                    'phone' => $student->user->phone ?? 'N/A',
                    'current_amount' => $application ? $application->approved_amount : 0,
                    'scholarship_title' => $application ? $application->scholarship->scholarship_title : 'N/A'
                ];
            });

        return response()->json($students);
    }
}

