<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Student;
use App\Models\Scholarship;

class StudentRenewalController extends Controller
{
    /**
     * Show student's renewal applications
     */
    public function index()
    {
        $user = Auth::user();
        $student = Student::where('user_id', $user->id)->first();
        
        if (!$student) {
            return redirect()->route('student_dashboard')
                ->with('error', 'Student profile not found.');
        }

        $renewals = DB::table('renewal_forms as rf')
            ->join('scholarships as sch', 'rf.scholarship_id', '=', 'sch.id')
            ->select([
                'rf.*',
                'sch.scholarship_title',
                'sch.amount as scholarship_amount'
            ])
            ->where('rf.student_id', $student->id)
            ->orderBy('rf.created_at', 'desc')
            ->get();

        return view('web.student.renewals.index', compact('renewals', 'student'));
    }

    /**
     * Show renewal application form
     */
    public function create()
    {
        $user = Auth::user();
        $student = Student::where('user_id', $user->id)->first();
        
        if (!$student) {
            return redirect()->route('student_dashboard')
                ->with('error', 'Student profile not found.');
        }

        // Get student's current scholarships (all approved applications are considered active)
        $currentScholarships = DB::table('approved_applications as aa')
            ->join('scholarships as sch', 'aa.scholarship_id', '=', 'sch.id')
            ->select([
                'aa.scholarship_id',
                'sch.scholarship_title',
                'sch.amount',
                'sch.level'
            ])
            ->where('aa.student_id', $student->id)
            ->get();

        // Get available scholarships for upgrade
        $availableScholarships = Scholarship::where('status', 'ACTIVE')
            ->whereNotIn('id', $currentScholarships->pluck('scholarship_id'))
            ->get();

        return view('web.student.renewals.create', compact('student', 'currentScholarships', 'availableScholarships'));
    }

    /**
     * Store renewal application
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $student = Student::where('user_id', $user->id)->first();
        
        if (!$student) {
            return redirect()->route('student_dashboard')
                ->with('error', 'Student profile not found.');
        }

        $request->validate([
            'scholarship_id' => 'required|exists:scholarships,id',
            'level' => 'required|string|max:191',
            'class_degree' => 'required|string|max:191',
            'marks_cgpa1' => 'required|string|max:191',
            'date1' => 'required|date',
            'marks_cgpa2' => 'nullable|string|max:191',
            'date2' => 'nullable|date|after:date1',
            'achievement' => 'required|string',
            'financial' => 'required|string',
            'opinion' => 'required|string'
        ]);

        // Check if student already has a pending renewal for this scholarship
        $existingRenewal = DB::table('renewal_forms')
            ->where('student_id', $student->id)
            ->where('scholarship_id', $request->scholarship_id)
            ->first();

        if ($existingRenewal) {
            return redirect()->back()
                ->with('error', 'You already have a renewal application for this scholarship.')
                ->withInput();
        }

        // Create renewal application
        DB::table('renewal_forms')->insert([
            'tenant_id' => $student->tenant_id,
            'student_id' => $student->id,
            'scholarship_id' => $request->scholarship_id,
            'level' => $request->level,
            'class_degree' => $request->class_degree,
            'marks_cgpa1' => $request->marks_cgpa1,
            'date1' => $request->date1,
            'marks_cgpa2' => $request->marks_cgpa2,
            'date2' => $request->date2,
            'achievement' => $request->achievement,
            'financial' => $request->financial,
            'opinion' => $request->opinion,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->route('student.renewals.index')
            ->with('success', 'Renewal application submitted successfully!');
    }

    /**
     * Show renewal application details
     */
    public function show($id)
    {
        $user = Auth::user();
        $student = Student::where('user_id', $user->id)->first();
        
        if (!$student) {
            return redirect()->route('student_dashboard')
                ->with('error', 'Student profile not found.');
        }

        $renewal = DB::table('renewal_forms as rf')
            ->join('scholarships as sch', 'rf.scholarship_id', '=', 'sch.id')
            ->select([
                'rf.*',
                'sch.scholarship_title',
                'sch.amount as scholarship_amount',
                'sch.level as scholarship_level'
            ])
            ->where('rf.id', $id)
            ->where('rf.student_id', $student->id)
            ->first();

        if (!$renewal) {
            return redirect()->route('student.renewals.index')
                ->with('error', 'Renewal application not found.');
        }

        return view('web.student.renewals.show', compact('renewal'));
    }
}
