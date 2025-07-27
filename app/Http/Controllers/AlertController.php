<?php

namespace App\Http\Controllers;

use App\Models\AdminAlert;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AlertController extends Controller
{
    /**
     * Display a listing of alerts
     */
    public function index(Request $request)
    {
        $query = AdminAlert::with(['student', 'reviewedBy'])
            ->orderBy('priority', 'desc')
            ->orderBy('created_at', 'desc');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            // Default to pending alerts
            $query->where('status', AdminAlert::STATUS_PENDING);
        }

        // Filter by priority
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        // Filter by alert type
        if ($request->filled('alert_type')) {
            $query->where('alert_type', $request->alert_type);
        }

        $alerts = $query->paginate(20);

        // Get counts for dashboard
        $alertCounts = [
            'pending' => AdminAlert::pending()->count(),
            'critical' => AdminAlert::critical()->pending()->count(),
            'high_priority' => AdminAlert::highPriority()->pending()->count(),
            'total' => AdminAlert::count()
        ];

        return view('admin.alerts.index', compact('alerts', 'alertCounts'));
    }

    /**
     * Display the specified alert
     */
    public function show(AdminAlert $alert)
    {
        $alert->load(['student.user', 'student.scholarships', 'reviewedBy']);
        
        return view('admin.alerts.show', compact('alert'));
    }

    /**
     * Update alert status
     */
    public function update(Request $request, AdminAlert $alert)
    {
        $request->validate([
            'status' => 'required|in:REVIEWED,RESOLVED,DISMISSED',
            'admin_notes' => 'nullable|string|max:1000'
        ]);

        $alert->update([
            'status' => $request->status,
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
            'admin_notes' => $request->admin_notes
        ]);

        return redirect()->route('alerts.index')
            ->with('success', 'Alert updated successfully');
    }

    /**
     * Create a new alert manually
     */
    public function create()
    {
        $students = Student::with('user')->get();
        
        return view('admin.alerts.create', compact('students'));
    }

    /**
     * Store a new alert
     */
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'alert_type' => 'required|string',
            'priority' => 'required|in:LOW,MEDIUM,HIGH,CRITICAL',
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'deadline' => 'nullable|date'
        ]);

        AdminAlert::create($request->all());

        return redirect()->route('alerts.index')
            ->with('success', 'Alert created successfully');
    }

    /**
     * Generate alert for student academic milestone
     */
    public static function generateAcademicAlert(Student $student, $milestoneType, $priority = 'MEDIUM')
    {
        $alertData = self::getAlertDataForMilestone($milestoneType, $student);
        
        AdminAlert::create([
            'student_id' => $student->id,
            'alert_type' => $alertData['type'],
            'priority' => $priority,
            'title' => $alertData['title'],
            'message' => $alertData['message'],
            'deadline' => $alertData['deadline'] ?? null
        ]);
    }

    /**
     * Get alert data based on milestone type
     */
    private static function getAlertDataForMilestone($milestoneType, Student $student)
    {
        switch ($milestoneType) {
            case 'SSC_COMPLETED':
                return [
                    'type' => AdminAlert::TYPE_SSC_COMPLETED,
                    'title' => 'SSC Completion - Action Required',
                    'message' => "Student {$student->name} has completed SSC. Review for scholarship renewal or termination.",
                    'deadline' => now()->addDays(30)
                ];
            
            case 'HSC_COMPLETED':
                return [
                    'type' => AdminAlert::TYPE_HSC_COMPLETED,
                    'title' => 'HSC Completion - Action Required',
                    'message' => "Student {$student->name} has completed HSC. Review for university scholarship eligibility.",
                    'deadline' => now()->addDays(30)
                ];
            
            case 'RENEWAL_DUE':
                return [
                    'type' => AdminAlert::TYPE_RENEWAL_DUE,
                    'title' => 'Scholarship Renewal Due',
                    'message' => "Student {$student->name} scholarship renewal is due for review.",
                    'deadline' => now()->addDays(14)
                ];
            
            default:
                return [
                    'type' => AdminAlert::TYPE_RENEWAL_DUE,
                    'title' => 'Academic Update Required',
                    'message' => "Student {$student->name} requires academic review.",
                    'deadline' => now()->addDays(14)
                ];
        }
    }
}
