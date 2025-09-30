<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Student;
use App\Models\Scholarship;
use App\Models\ApprovedApplication;

class RenewalController extends Controller
{
    /**
     * Display renewal applications for admin review
     */
    public function index(Request $request)
    {
        // Check if renewal_forms table has data
        $totalRenewals = DB::table('scholarship_renewals')->count();
        
        if ($totalRenewals == 0) {
            // No renewals exist, show empty state
            return view('admin.renewals.index', [
                'renewals' => collect([]),
                'summary' => [
                    'pending' => 0,
                    'approved' => 0,
                    'rejected' => 0,
                    'overdue' => 0
                ],
                'message' => 'No renewal applications found.'
            ]);
        }

        $query = DB::table('scholarship_renewals as sr')
            ->join('students as st', 'sr.student_id', '=', 'st.id')
            ->join('scholarships as sch', 'sr.current_scholarship_id', '=', 'sch.id')
            ->select([
                'sr.*',
                'st.name as student_name',
                'st.phone as student_phone',
                'sch.scholarship_title as current_scholarship'
            ])
            ->orderBy('sr.created_at', 'desc');

        $renewals = $query->paginate(20);

        // Get summary counts (simplified since we don't have status field)
        $summary = [
            'pending' => $totalRenewals,
            'approved' => 0,
            'rejected' => 0,
            'overdue' => 0
        ];

        return view('admin.renewals.index', compact('renewals', 'summary'));
    }

    /**
     * Show renewal application details
     */
    public function show($id)
    {
        $renewal = DB::table('scholarship_renewals as sr')
            ->join('students as st', 'sr.student_id', '=', 'st.id')
            ->join('scholarships as current_sch', 'sr.current_scholarship_id', '=', 'current_sch.id')
            ->leftJoin('scholarships as requested_sch', 'sr.requested_scholarship_id', '=', 'requested_sch.id')
            ->select([
                'sr.*',
                'st.name as student_name',
                'st.email as student_email',
                'st.phone as student_phone',
                'current_sch.scholarship_title as current_scholarship',
                'current_sch.level as current_level',
                'requested_sch.scholarship_title as requested_scholarship',
                'requested_sch.level as requested_level'
            ])
            ->where('sr.id', $id)
            ->first();

        if (!$renewal) {
            return redirect()->route('renewals.index')
                ->with('error', 'Renewal application not found.');
        }

        return view('admin.renewals.show', compact('renewal'));
    }

    /**
     * Process renewal application (approve/reject)
     */
    public function process(Request $request, $id)
    {
        $request->validate([
            'action' => 'required|in:approve,reject,request_documents',
            'admin_notes' => 'required|string|max:1000'
        ]);

        $renewal = DB::table('scholarship_renewals')->where('id', $id)->first();
        
        if (!$renewal) {
            return redirect()->route('renewals.index')
                ->with('error', 'Renewal application not found.');
        }

        $status = match($request->action) {
            'approve' => 'APPROVED',
            'reject' => 'REJECTED',
            'request_documents' => 'REQUIRES_DOCUMENTS',
        };

        // Update renewal record
        DB::table('scholarship_renewals')
            ->where('id', $id)
            ->update([
                'status' => $status,
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
                'admin_notes' => $request->admin_notes,
                'updated_at' => now()
            ]);

        // If approved, auto-migrate to 2025 scholarship
        if ($status === 'APPROVED') {
            // Auto-migrate to 2025 scholarship with the NEW requested amount
            $this->autoMigrateToTwentyTwentyFive($renewal->student_id, $renewal->requested_amount);

            // If level change requested, update scholarship assignment
            if ($renewal->requested_scholarship_id && $renewal->requested_scholarship_id != $renewal->current_scholarship_id) {
                // Update scholarship assignment to new scholarship
                DB::table('scholarship_student')
                    ->where('student_id', $renewal->student_id)
                    ->where('scholarship_id', $renewal->current_scholarship_id)
                    ->update([
                        'scholarship_id' => $renewal->requested_scholarship_id
                    ]);
            }

            // Automatically create monthly statement for the current month
            $this->createMonthlyStatementForRenewal($renewal);
        }

        $message = match($status) {
            'APPROVED' => 'Renewal application approved successfully.',
            'REJECTED' => 'Renewal application rejected.',
            'REQUIRES_DOCUMENTS' => 'Additional documents requested from student.',
        };

        return redirect()->route('renewals.show', $id)
            ->with('success', $message);
    }

    /**
     * Create a renewal application (for admin use)
     */
    public function create()
    {
        // Get students who have approved applications but NO existing approved renewals for current year
        $students = DB::table('students as s')
            ->join('approved_applications as aa', 's.id', '=', 'aa.student_id')
            ->join('scholarships as sch', 'aa.scholarship_id', '=', 'sch.id')
            ->leftJoin('scholarship_renewals as sr', function($join) {
                $join->on('s.id', '=', 'sr.student_id')
                     ->where('sr.academic_year', '=', date('Y'))
                     ->where('sr.status', '=', 'APPROVED');
            })
            ->whereNull('sr.id') // Only students without approved renewals for current year
            ->select('s.id', 's.name', 's.phone', 's.email', 'sch.scholarship_title', 'sch.level', 'aa.approved_amount')
            ->orderBy('s.name')
            ->get();

        $scholarships = Scholarship::where('status', 'ACTIVE')->get();

        return view('admin.renewals.create', compact('students', 'scholarships'));
    }

    /**
     * Store a new renewal application
     */
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'current_scholarship_id' => 'required|exists:scholarships,id',
            'renewal_type' => 'required|in:SAME_LEVEL,LEVEL_UPGRADE,AMOUNT_CHANGE',
            'requested_scholarship_id' => 'nullable|exists:scholarships,id',
            'requested_amount' => 'required|numeric|min:0',
            'review_deadline' => 'required|date|after:today'
        ]);

        // Get current scholarship amount
        $currentScholarship = Scholarship::find($request->current_scholarship_id);

        DB::table('scholarship_renewals')->insert([
            'student_id' => $request->student_id,
            'current_scholarship_id' => $request->current_scholarship_id,
            'academic_year' => date('Y'),
            'renewal_type' => $request->renewal_type,
            'requested_scholarship_id' => $request->requested_scholarship_id,
            'current_amount' => $currentScholarship->amount,
            'requested_amount' => $request->requested_amount,
            'application_date' => now(),
            'review_deadline' => $request->review_deadline,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->route('renewals.index')
            ->with('success', 'Renewal application created successfully.');
    }

    /**
     * Create renewal application for a student (Admin functionality)
     */
    public function createRenewal(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'renewal_type' => 'required|in:CONTINUE_SAME,UPGRADE_LEVEL,CHANGE_AMOUNT',
            'target_scholarship_id' => 'required_if:renewal_type,UPGRADE_LEVEL|nullable|exists:scholarships,id',
            'requested_amount' => 'required|numeric|min:0',
            'review_deadline' => 'required|date|after:today',
            'renewal_reason' => 'nullable|string',
            'admin_notes' => 'nullable|string'
        ]);

        $student = Student::find($request->student_id);
        
        // Get current scholarship information
        $currentApprovedApp = ApprovedApplication::where('student_id', $request->student_id)->first();
        $currentScholarshipId = $currentApprovedApp ? $currentApprovedApp->scholarship_id : null;
        $currentAmount = $currentApprovedApp ? $currentApprovedApp->approved_amount : 0;

        // Map form values to database enum values
        $renewalTypeMapping = [
            'CONTINUE_SAME' => 'SAME_LEVEL',
            'UPGRADE_LEVEL' => 'LEVEL_UPGRADE',
            'CHANGE_AMOUNT' => 'AMOUNT_CHANGE'
        ];
        $dbRenewalType = $renewalTypeMapping[$request->renewal_type];

        // Determine target scholarship ID
        $targetScholarshipId = null;
        if ($request->renewal_type === 'UPGRADE_LEVEL' && $request->target_scholarship_id) {
            $targetScholarshipId = $request->target_scholarship_id;
        } else {
            // For same level or amount change, keep current scholarship or auto-map to 2025 version
            $targetScholarshipId = $this->mapTo2025Scholarship($currentScholarshipId, $student);
        }

        // Create renewal record in scholarship_renewals table
        DB::table('scholarship_renewals')->insert([
            'student_id' => $request->student_id,
            'current_scholarship_id' => $currentScholarshipId,
            'academic_year' => date('Y'),
            'renewal_type' => $dbRenewalType,
            'requested_scholarship_id' => $targetScholarshipId,
            'current_amount' => $currentAmount,
            'requested_amount' => $request->requested_amount,
            'renewal_reason' => $request->renewal_reason,
            'admin_notes' => $request->admin_notes,
            'status' => 'PENDING',
            'review_deadline' => $request->review_deadline,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->route('renewals.index')
            ->with('success', 'Renewal application created successfully.');
    }

    /**
     * Show form to create renewal for a student
     */
    public function createForm($student_id = null)
    {
        // Get students with their current scholarship information
        $students = DB::select("
            SELECT DISTINCT s.id, s.name, s.phone, s.email,
                   sch.scholarship_title as current_scholarship_title,
                   aa.approved_amount as current_amount,
                   CASE 
                       WHEN aa.id IS NOT NULL THEN 'ACTIVE'
                       ELSE 'INACTIVE'
                   END as scholarship_status
            FROM students s
            LEFT JOIN approved_applications aa ON s.id = aa.student_id
            LEFT JOIN scholarships sch ON aa.scholarship_id = sch.id
            WHERE aa.id IS NOT NULL
            ORDER BY s.name ASC
        ");
        
        // Get only ACTIVE scholarships for renewal/upgrade options
        $activeScholarships = DB::select("
            SELECT id, scholarship_title, amount
            FROM scholarships 
            WHERE status = 'ACTIVE'
            ORDER BY scholarship_title ASC
        ");
        
        $selectedStudent = $student_id ? Student::find($student_id) : null;

        return view('admin.renewals.create_form', compact('students', 'selectedStudent', 'activeScholarships'));
    }

    /**
     * Map original scholarship to its 2025 equivalent based on student's current level
     */
    private function mapTo2025Scholarship($originalScholarshipId, $student = null)
    {
        // If we have student information, check their current academic level
        if ($student && $student->degree_information) {
            $currentLevel = strtolower($student->degree_information->level ?? '');
            
            // Map based on current academic level
            if (strpos($currentLevel, 'undergraduate') !== false || 
                strpos($currentLevel, 'bachelor') !== false ||
                strpos($currentLevel, 'university') !== false) {
                return 11; // Undergraduate Students 2025
            } elseif (strpos($currentLevel, 'college') !== false ||
                      strpos($currentLevel, 'hsc') !== false ||
                      strpos($currentLevel, 'higher secondary') !== false) {
                return 10; // College Students 2025
            }
        }
        
        // Fallback to original mapping if no student level information
        $scholarshipMappings = [
            3 => 10, // College Students -> College Students 2025
            4 => 11, // Undergraduate Students -> Undergraduate Students 2025
            // Add more mappings as needed
        ];
        
        return $scholarshipMappings[$originalScholarshipId] ?? null;
    }

    /**
     * Auto-migrate a student's approved application to the 2025 equivalent.
     */
    private function autoMigrateToTwentyTwentyFive($studentId, $requestedAmount = null)
    {
        try {
            $student = Student::find($studentId);
            if (!$student) {
                return false;
            }

            // Get their current approved application to determine scholarship type
            $currentApprovedApp = ApprovedApplication::where('student_id', $studentId)->first();
            
            if (!$currentApprovedApp) {
                return false; // No approved application found
            }
            
            // Map original scholarship to 2025 equivalent based on student's academic level
            $scholarship2025Id = $this->mapTo2025Scholarship($currentApprovedApp->scholarship_id, $student);
            
            if (!$scholarship2025Id) {
                return false; // No 2025 equivalent found
            }
            
            // Check if already exists in 2025 scholarship
            $existing2025App = ApprovedApplication::where('student_id', $studentId)
                ->where('scholarship_id', $scholarship2025Id)
                ->first();
            
            if ($existing2025App) {
                // Update the existing application with the new requested amount if provided
                if ($requestedAmount !== null) {
                    $existing2025App->update([
                        'approved_amount' => $requestedAmount,
                        'updated_at' => now()
                    ]);
                }
                return true; // Already migrated
            }
            
            // Use requested amount if provided, otherwise use current amount
            $approvedAmount = $requestedAmount ?? $currentApprovedApp->approved_amount;
            
            // Create new approved application for 2025 scholarship
            ApprovedApplication::create([
                'student_id' => $studentId,
                'scholarship_id' => $scholarship2025Id,
                'approved_amount' => $approvedAmount,
                'approved_cost' => $currentApprovedApp->approved_cost ?? 0,
                'account_id' => $currentApprovedApp->account_id,
                'created_at' => now(),
                'updated_at' => now()
            ]);
            
            // Add to scholarship_student pivot table if not exists
            $pivotExists = DB::table('scholarship_student')
                ->where('student_id', $studentId)
                ->where('scholarship_id', $scholarship2025Id)
                ->exists();
            
            if (!$pivotExists) {
                DB::table('scholarship_student')->insert([
                    'student_id' => $studentId,
                    'scholarship_id' => $scholarship2025Id,
                    'is_approve' => 1,
                    'mentor_id' => null,
                    'is_review' => 1,
                    'is_assign' => 1
                ]);
            }
            
            return true; // Migration successful
        } catch (\Exception $e) {
            return false; // Migration failed
        }
    }

    /**
     * Automatically create a monthly statement for a renewal application.
     */
    private function createMonthlyStatementForRenewal($renewal)
    {
        try {
            $student = Student::find($renewal->student_id);
            if (!$student) {
                return false;
            }

            $currentApprovedApp = ApprovedApplication::where('student_id', $renewal->student_id)->first();
            if (!$currentApprovedApp) {
                return false;
            }

            $scholarship = Scholarship::find($currentApprovedApp->scholarship_id);
            if (!$scholarship) {
                return false;
            }

            // Get current month and year
            $currentDate = now();
            $monthYear = $currentDate->format('Y-m-01'); // First day of current month

            // Check if a statement for this month already exists
            $existingStatement = DB::table('monthly_statements')
                ->where('student_id', $renewal->student_id)
                ->where('scholarship_id', $currentApprovedApp->scholarship_id)
                ->where('month_year', $monthYear)
                ->first();

            if ($existingStatement) {
                return true; // Statement already exists
            }

            // Get the next available ID for monthly_statements
            $nextId = DB::table('monthly_statements')->max('id') + 1;

            // Get account type to calculate charges
            $account = DB::table('accounts')->where('id', $currentApprovedApp->account_id)->first();
            $charges = 0;
            
            if ($account && in_array(strtolower($account->account_type), ['bkash', 'nagad', 'rocket', 'upay'])) {
                $charges = $currentApprovedApp->approved_amount * 0.02; // 2% charge for mobile money
            }

            $grandTotal = $currentApprovedApp->approved_amount + $charges;

            DB::table('monthly_statements')->insert([
                'id' => $nextId,
                'student_id' => $renewal->student_id,
                'scholarship_id' => $currentApprovedApp->scholarship_id,
                'approved_amount' => $currentApprovedApp->approved_amount,
                'approval_cost' => $currentApprovedApp->approval_cost ?? 0,
                'charges' => $charges,
                'grand_total' => $grandTotal,
                'month_year' => $monthYear,
                'note' => 'Auto-generated from approved renewal',
                'account_id' => $currentApprovedApp->account_id,
                'status' => 'PENDING',
                'created_at' => now(),
                'updated_at' => now()
            ]);

            return true; // Statement created successfully
        } catch (\Exception $e) {
            \Log::error('Failed to create monthly statement for renewal: ' . $e->getMessage());
            return false; // Statement creation failed
        }
    }
}
