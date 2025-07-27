<?php

namespace App\Http\Controllers\CommonControllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\AdminAlert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{

    public function index()
    {
        // Get dashboard statistics
        $stats = [
            'total_students' => DB::table('students')->count(),
            'active_scholarships' => DB::table('scholarships')->where('is_active', true)->count(),
            'pending_alerts' => AdminAlert::pending()->count(),
            'critical_alerts' => AdminAlert::critical()->pending()->count(),
            'pending_renewals' => DB::table('scholarship_renewals')->where('status', 'PENDING')->count(),
            'total_mentors' => DB::table('mentors')->count()
        ];

        // Get recent alerts for quick view
        $recentAlerts = AdminAlert::with(['student'])
            ->pending()
            ->orderBy('priority', 'desc')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('common_views.dashboard', compact('stats', 'recentAlerts'));
    }



    public function profile_photo_upload(Request $request)
    {
        $data = $request->image;


        list($type, $data) = explode(';', $data);
        list(, $data)      = explode(',', $data);


        $data = base64_decode($data);
        //$image_name= time().'.png';
        $image_name = 'USER' . $request->user_id . '-' . time() . '.png';

        // if(public_path('storage') . "/uploaded_photo/user_photo"){
        //     $path = public_path('storage') . "/uploaded_photo/user_photo/" . $image_name;
        // }
        //     mkdir(public_path('storage') . "/uploaded_photo/user_photo" . '/', 0777, true);
        
        $path = public_path('storage') . "/uploaded_photo/user_photo/" . $image_name;


        file_put_contents($path, $data);
        $user = User::findOrFail($request->user_id);

        $photo = $user->photo_url;
        if ($photo) {
            $filename = public_path('storage') . $photo;
            File::delete($filename);
        }

        $user->photo_url = "/uploaded_photo/user_photo/" . $image_name;
        $user->save();


        return response()->json(['success' => 'done']);
    }
}
