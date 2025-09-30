<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\Helper as HelpersHelper;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Auth;
use App\Helpers\Helper;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:4', 'confirmed'],
            'phone' => ['required', 'min:11','unique:users'],
        ]);
    }

    public function sendOtp(Request $request)
    {
        $this->validate($request, [
            'phone' => ['required', 'min:11','unique:users'],
            'name' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:4', 'confirmed'],
            'email' => ['nullable', 'string', 'email', 'max:255', 'unique:users'],
        ]);

        $count = session('count');
        if (!$count) {
           $count = 0;
        }
        $count = $count +1;
        session(['count' => $count]);
        if ($count>2) {
            return redirect('/register');
        }

        $phone=$request->input('phone');
        $phone_code = substr($phone,0,3);
        if ($phone_code != "+88") {
            $contracts = "+88".$phone;
        }
        else{
            $contracts = $phone;
        }
        
        // HARDCODED OTP for testing - always use 12345
        $otp = "12345";
        $otp_hash = Hash::make($otp);
        session(['otp' => $otp_hash]);
        $message = "Your OTP is: ".$otp." - Shikkha Britti";

        // Comment out the SMS sending for now - using hardcoded OTP
        // $smsResponse = Helper::sendSMS($contracts,$message);

        $user = new User();
        $user->name = $request->input('name');
        $user->email = $request->input('email') ?? NULL;
        $user->password = Hash::make($request->input('password'));
        $user->phone = $phone;
        $user->photo_url = null;

        session(['user' => $user]);

        return view('auth.otp-verify');
    }

    public function OtpVerify(Request $request)
    {

        if(!session('otp')){
             return redirect('/register');
        }
        return view('auth.otp-verify');
    }


    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(Request $request)
    {
        $this->validate($request, [
            'otp' => 'required|string',
        ]);

        $input_otp = $request->input('otp');
        $otp_hash = session('otp');

        if (Hash::check($input_otp, $otp_hash)) {
            $userData = session('user');
            
            try {
                // Create a new User model with fresh database connection
                $user = new User();
                $user->name = $userData->name;
                $user->email = $userData->email;
                $user->phone = $userData->phone;
                $user->password = $userData->password; // Already hashed
                $user->photo_url = null;
                $user->user_type = 'STUDENT';
                
                // Save the user to the database
                $user->save();
                
                \Log::info('User successfully created: ' . $user->name . ' (ID: ' . $user->id . ')');
                
                // Clear the session data
                $request->session()->forget(['otp', 'user', 'count']);
                
                // Login the user using Auth::login with the saved user
                Auth::login($user);
                
                // Try to assign student role (but don't fail if it doesn't work)
                try {
                    $role = Role::firstOrCreate(['name' => 'STUDENT']);
                    $user->assignRole($role);
                } catch (\Exception $roleException) {
                    // Role assignment failed, but continue with registration
                    \Log::warning('Role assignment failed during registration: ' . $roleException->getMessage());
                }
                
                $request->session()->flash('status', 'Registration successful!');
                return redirect('/student/student-dashboard');
                
            } catch (\Exception $e) {
                // Log the actual error for debugging
                \Log::error('Registration failed: ' . $e->getMessage());
                \Log::error('Stack trace: ' . $e->getTraceAsString());
                return back()->with('message', 'Registration failed: ' . $e->getMessage());
            }
        } else {
            return back()->with('message', 'Sorry wrong OTP.');
        }
    }
}
