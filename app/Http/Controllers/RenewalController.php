<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Student;
use App\Models\Scholarship;

class RenewalController extends Controller
{
    /**
     * Display renewal applications for admin review
     */
    public function index(Request $request)
    {
        $query = DB::table('scholarship_renewals as sr')
            ->join('students as st', 'sr.student_id', '=', 'st.id')
            ->join('scholarships as sch', 'sr.current_scholarship_id', '=', 'sch.id')
            ->leftJoin('users as u', 'sr.reviewed_by', '=', 'u.id')
            ->select([
                'sr.*',
                'st.name as student_name',
                'st.phone as student_phone',
                'sch.scholarship_title as current_scholarship',
                'u.name as reviewed_by_name'
            ])
            ->orderBy('sr.review_deadline', 'asc')
            ->orderBy('sr.created_at', 'desc');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('sr.status', $request->status);
        }

        $renewals = $query->paginate(20);

        // Get summary counts
        $summary = [
            'pending' => DB::table('scholarship_renewals')->where('status', 'PENDING')->count(),
            'approved' => DB::table('scholarship_renewals')->where('status', 'APPROVED')->count(),
            'rejected' => DB::table('scholarship_renewals')->where('status', 'REJECTED')->count(),
            'overdue' => DB::table('scholarship_renewals')
                ->where('status', 'PENDING')
                ->where('review_deadline', '<', now())
                ->count()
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
            ->leftJoin('users as reviewer', 'sr.reviewed_by', '=', 'reviewer.id')
            ->select([
                'sr.*',
                'st.name as student_name',
                'st.email as student_email',
                'st.phone as student_phone',
                'st.scholarship_status',
                'current_sch.scholarship_title as current_scholarship',
                'current_sch.level as current_level',
                'requested_sch.scholarship_title as requested_scholarship',
                'requested_sch.level as requested_level',
                'reviewer.name as reviewed_by_name'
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
            'admin_notes' => 'required|string|max:1000',
            'rejection_reason' => 'required_if:action,reject|string|max:500'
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
                'rejection_reason' => $request->rejection_reason,
                'updated_at' => now()
            ]);

        // If approved, update student's scholarship status
        if ($status === 'APPROVED') {
            // Update student status
            DB::table('students')
                ->where('id', $renewal->student_id)
                ->update([
                    'scholarship_status' => 'RENEWED',
                    'last_academic_update' => now()
                ]);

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
        }

        // If rejected, update student status
        if ($status === 'REJECTED') {
            DB::table('students')
                ->where('id', $renewal->student_id)
                ->update([
                    'scholarship_status' => 'TERMINATED',
                    'last_academic_update' => now()
                ]);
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
        $students = Student::with('user')->where('scholarship_status', 'ACTIVE')->get();
        $scholarships = Scholarship::where('is_active', true)->get();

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
}
