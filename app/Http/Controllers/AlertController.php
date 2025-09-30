<?php

namespace App\Http\Controllers;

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
        // Since admin_alerts table doesn't exist, show empty state
        $alerts = collect([]);
        
        $alertCounts = [
            'pending' => 0,
            'critical' => 0,
            'high_priority' => 0,
            'total' => 0
        ];

        $message = 'Alert system is not currently available. The admin_alerts table does not exist in the database.';

        return view('admin.alerts.index', compact('alerts', 'alertCounts', 'message'));
    }

    /**
     * Display the specified alert
     */
    public function show($id)
    {
        return redirect()->route('alerts.index')
            ->with('error', 'Alert system not available.');
    }

    /**
     * Update alert status
     */
    public function update(Request $request, $id)
    {
        return redirect()->route('alerts.index')
            ->with('error', 'Alert system not available.');
    }

    /**
     * Create a new alert manually
     */
    public function create()
    {
        return redirect()->route('alerts.index')
            ->with('error', 'Alert system not available.');
    }

    /**
     * Store a new alert
     */
    public function store(Request $request)
    {
        return redirect()->route('alerts.index')
            ->with('error', 'Alert system not available.');
    }

    /**
     * Generate alert for student academic milestone
     */
    public static function generateAcademicAlert(Student $student, $milestoneType, $priority = 'MEDIUM')
    {
        $alertData = self::getAlertDataForMilestone($milestoneType, $student);
        
        // AdminAlert::create([
        //     'student_id' => $student->id,
        //     'alert_type' => $alertData['type'],
        //     'priority' => $priority,
        //     'title' => $alertData['title'],
        //     'message' => $alertData['message'],
        //     'deadline' => $alertData['deadline'] ?? null
        // ]);
    }

    /**
     * Get alert data based on milestone type
     */
    private static function getAlertDataForMilestone($milestoneType, Student $student)
    {
        switch ($milestoneType) {
            case 'SSC_COMPLETED':
                return [
                    'type' => 'SSC_COMPLETED', // Assuming a type for this context
                    'title' => 'SSC Completion - Action Required',
                    'message' => "Student {$student->name} has completed SSC. Review for scholarship renewal or termination.",
                    'deadline' => now()->addDays(30)
                ];
            
            case 'HSC_COMPLETED':
                return [
                    'type' => 'HSC_COMPLETED', // Assuming a type for this context
                    'title' => 'HSC Completion - Action Required',
                    'message' => "Student {$student->name} has completed HSC. Review for university scholarship eligibility.",
                    'deadline' => now()->addDays(30)
                ];
            
            case 'RENEWAL_DUE':
                return [
                    'type' => 'RENEWAL_DUE', // Assuming a type for this context
                    'title' => 'Scholarship Renewal Due',
                    'message' => "Student {$student->name} scholarship renewal is due for review.",
                    'deadline' => now()->addDays(14)
                ];
            
            default:
                return [
                    'type' => 'ACADEMIC_UPDATE_REQUIRED', // Assuming a type for this context
                    'title' => 'Academic Update Required',
                    'message' => "Student {$student->name} requires academic review.",
                    'deadline' => now()->addDays(14)
                ];
        }
    }
}
