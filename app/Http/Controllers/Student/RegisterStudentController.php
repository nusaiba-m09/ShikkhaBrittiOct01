<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Student;
use App\Models\Degree;
use App\Models\Achievement;
use App\Models\User;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

use Spatie\Permission\Traits\HasRoles;



class RegisterStudentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login')->with('message', 'Please login first.');
        }
        
        $student_data = $user->student_information;

        return view('web.student.student-dashboard', [
            'student_data' => $student_data,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $student_data = User::find(Auth::user()->id)->student_information;

        return view('web.student.student-profile-create', [
            'student_data' => $student_data,
            'degree_levels' => Degree::degree_levels,
            'class_school' => Degree::class_school,
            'class_college' => Degree::class_college,
            'class_uni' => Degree::class_uni,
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
            'user_id' => 'required',
            'name' => 'required',
            'phone' => 'required',
            'dob' => 'nullable', // Made optional
            'email' => 'nullable|email', // Made optional but validate email format if provided
            'father_name' => 'required',
            'mother_name' => 'required',
            'aim_in_life' => 'required',
            'gender' => 'required',
            'reference_name' => 'required',
            'reference_profession' => 'required',
            'reference_phone' => 'nullable',
            'family_income' => 'required',
            'income_source' => 'required',
            'reason' => 'required',
            // 'same_as_parmanent'=>'required',
        ]);

        // Generating Student Unique ID
        $ldate = date('ym');
        $user_id = Auth()->user()->id;
        $last_digit = sprintf("%03d", $user_id);
        $sid = $ldate . $last_digit;


        $student = new Student();
        $student->user_id = $request->user_id;
        $student->sid = $sid;
        $student->name = $request->name;
        $student->email = $request->email;
        $student->phone = $request->phone;
        $student->dob = $request->dob;

        $student->father_name = $request->father_name;
        $student->father_profession = $request->father_profession;
        $student->mother_name = $request->mother_name;
        $student->mother_profession = $request->mother_profession;
        $student->siblings = $request->siblings;
        $student->aim_in_life = $request->aim_in_life;

        $student->gender = $request->gender;

        $student->reference_name = $request->reference_name;
        $student->reference_profession = $request->reference_profession;
        $student->reference_phone = $request->reference_phone;

        $student->family_income = $request->family_income;
        $student->income_source = $request->income_source;
        $student->other_scholarship = $request->other_scholarship;
        $student->reason = $request->reason;
        $student->save();



        $achievement_input = request('achievement');
        if ($achievement_input) {
            $student_achievement = collect();
            for ($i = 0; $i < count($achievement_input); $i++) {
                $achievement = new Achievement();
                $achievement->achievement = $achievement_input[$i];

                $student_achievement->push($achievement);
            }
            $student->achievements()->saveMany($student_achievement);
        }


        $this->validate($request, [
            'division_present' => 'required',
            'district_present' => 'required',
            'upazila_present' => 'required',
            'area_present' => 'required',
        ]);

        $address = new Address();
        $address->division = $request->division_present;
        $address->district = $request->district_present;
        $address->upazila = $request->upazila_present;
        $address->area = $request->area_present;
        $address->address_type = "PRESENT";
        $address->same_as_present = $request->has('same_as_present');
        $address->status = "ACTIVE";
        $student->address()->save($address);

        $same_as_present = $request->same_as_present;
        if ($same_as_present == 0) {
            $address = new Address();
            $address->division = $request->division_permanent;
            $address->district = $request->district_permanent;
            $address->upazila = $request->upazila_permanent;
            $address->area = $request->area_permanent;
            $address->address_type = "PERMANENT";
            $address->same_as_present = $request->has('same_as_present');
            $address->status = "ACTIVE";
            $student->address()->save($address);
        }

        $this->validate($request, [
            'level' => 'required',
            'institution' => 'required',
            'year' => 'required',
            'position' => 'required',
        ]);

        $level = $request->level;

        if ($level == "School") {
            $degree_level = $request->class_degree_sch;
        } else if ($level == "College") {
            $degree_level = $request->class_degree_col;
        } else if ($level == "Diploma") {
            $degree_level = NULL;
        } else {
            $degree_level = $request->class_degree_uni;
        }

        $degree = new Degree();
        $degree->student_id = $student->id;
        $degree->level = $request->level;

        $degree->class_degree = $degree_level;

        $degree->institution = $request->institution;
        $degree->position = $request->position;
        $degree->marks_cgpa = $request->marks_cgpa;
        $degree->semester = $request->semester;
        $degree->year = $request->year;

        $degree->ssc_year = $request->ssc_year;
        $degree->ssc_institution = $request->ssc_institution;
        $degree->ssc_gpa = $request->ssc_gpa;
        $degree->hsc_year = $request->hsc_year;
        $degree->hsc_institution = $request->hsc_institution;
        $degree->hsc_gpa = $request->hsc_gpa;
        $degree->bachelor_year = $request->bachelor_year;
        $degree->bachelor_institution = $request->bachelor_institution;
        $degree->bachelor_subject = $request->bachelor_subject;
        $degree->bachelor_cgpa = $request->bachelor_cgpa;

        $degree->save();

        $user = User::find($request->user_id);
        $role = Role::findOrCreate('STUDENT');
        $permission = Permission::findOrCreate('student-can');

        $role->givePermissionTo($permission);
        $role->givePermissionTo('apply-scholarship');
        $user->assignRole($role);


        return redirect()->route('available_scholarships', Auth::user()->id)->with('success', 'Congratulations! Profile created succesfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $student_data = User::find(Auth::user()->id)->student_information;

        if (!$student_data)
            return redirect()->route('student_profile_create');
        else
            $addresses_present = $student_data->address->where("address_type", "PRESENT");
        $addresses_permanent = $student_data->address->where("address_type", "PERMANENT");
        // dd( $addresses);

        $academic_data = Student::find($student_data->id)->degree_information;
        $achievements = Student::find($student_data->id)->achievements;

        // Handle case where academic_data might be null
        if (!$academic_data) {
            // Create a default academic_data object to prevent null errors
            $academic_data = (object) [
                'level' => 'Not provided',
                'institution' => 'Not provided', 
                'class_degree' => 'Not provided',
                'semester' => null,
                'year' => 'Not provided',
                'position' => 'Not provided',
                'marks_cgpa' => 'Not provided',
                'bachelor_year' => null,
                'bachelor_institution' => null,
                'bachelor_subject' => null,
                'bachelor_cgpa' => null,
                'hsc_year' => null,
                'hsc_institution' => null,
                'hsc_gpa' => null,
                'ssc_year' => null,
                'ssc_institution' => null,
                'ssc_gpa' => null
            ];
        }

        // dd($student_data);

        return view('web.student.student-profile', [
            'student_data' => $student_data,
            'academic_data' => $academic_data,
            'addresses_present' => $addresses_present,
            'addresses_permanent' => $addresses_permanent,
            'achievements' => $achievements,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($student_id)
    {
        $student_data = Student::findOrFail($student_id);
        $addresses_present = $student_data->address->where("address_type", "PRESENT");
        $addresses_permanent = $student_data->address->where("address_type", "PERMANENT");

        $academic_data = Student::find($student_data->id)->degree_information;
        
        // Handle case where academic_data might be null for edit form
        if (!$academic_data) {
            // Create a default academic_data object with all required properties
            $academic_data = (object) [
                'id' => null,
                'level' => '',
                'institution' => '',
                'class_degree' => '',
                'semester' => null,
                'year' => '',
                'position' => '',
                'marks_cgpa' => '',
                'bachelor_year' => null,
                'bachelor_institution' => null,
                'bachelor_subject' => null,
                'bachelor_cgpa' => null,
                'hsc_year' => null,
                'hsc_institution' => null,
                'hsc_gpa' => null,
                'ssc_year' => null,
                'ssc_institution' => null,
                'ssc_gpa' => null
            ];
        }
        
        $achievements = Student::find($student_data->id)->achievements;

        // dd($degree_levels);

        return view('web.student.student-profile-edit', [
            'student_data' => $student_data,
            'academic_data' => $academic_data,
            'addresses_present' => $addresses_present,
            'addresses_permanent' => $addresses_permanent,
            'achievements' => $achievements,
            'degree_levels' => Degree::degree_levels,
            'class_school' => Degree::class_school,
            'class_college' => Degree::class_college,
            'class_uni' => Degree::class_uni,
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
        \Log::info('🔄 Student Update Called', [
            'user_id' => auth()->id(),
            'student_id' => $request->student_id,
            'data' => $request->except(['_token'])
        ]);

        // dd($request->all());

        // Flexible validation - only validate basic required fields
        $this->validate($request, [
            'name' => 'nullable',
            'phone' => 'nullable',
            'dob' => 'nullable',
            'email' => 'nullable|email',
            'father_name' => 'nullable',
            'mother_name' => 'nullable',
            'gender' => 'nullable',
            'aim_in_life' => 'nullable',
        ]);

        $student_id = $request->input('student_id');
        
        // Check if student record exists, if not create one
        if ($student_id) {
            $student = Student::find($student_id);
        } else {
            // No student_id provided, check if user has a student record
            $user = Auth::user();
            $student = $user->student_information;
            
            if (!$student) {
                // Create new student record
                $ldate = date('ym');
                $user_id = $user->id;
                $last_digit = sprintf("%03d", $user_id);
                $sid = $ldate . $last_digit;
                
                $student = new Student();
                $student->user_id = $user->id;
                $student->sid = $sid;
            }
        }
        
        if (!$student) {
            return back()->with('error', 'Student record not found.');
        }

        // Only update fields that are provided (not empty)
        if ($request->filled('name')) $student->name = $request->name;
        if ($request->filled('email')) $student->email = $request->email;
        if ($request->filled('phone')) $student->phone = $request->phone;
        if ($request->filled('dob')) $student->dob = $request->dob;

        if ($request->filled('father_name')) $student->father_name = $request->father_name;
        if ($request->filled('father_profession')) $student->father_profession = $request->father_profession;
        if ($request->filled('mother_name')) $student->mother_name = $request->mother_name;
        if ($request->filled('mother_profession')) $student->mother_profession = $request->mother_profession;
        if ($request->filled('siblings')) $student->siblings = $request->siblings;
        if ($request->filled('aim_in_life')) $student->aim_in_life = $request->aim_in_life;

        if ($request->filled('gender')) $student->gender = $request->gender;

        if ($request->filled('reference_name')) $student->reference_name = $request->reference_name;
        if ($request->filled('reference_profession')) $student->reference_profession = $request->reference_profession;
        if ($request->filled('reference_phone')) $student->reference_phone = $request->reference_phone;

        if ($request->filled('family_income')) $student->family_income = $request->family_income;
        if ($request->filled('income_source')) $student->income_source = $request->income_source;
        if ($request->filled('other_scholarship')) $student->other_scholarship = $request->other_scholarship;
        if ($request->filled('reason')) $student->reason = $request->reason;
        
        $student->save();
        
        \Log::info('✅ Student Updated Successfully', [
            'student_id' => $student->id,
            'updated_fields' => array_keys($request->except(['_token', 'student_id', 'user_id']))
        ]);

        // Only validate and update academic information if it's provided
        if ($request->has('level') && !empty($request->level)) {
            $this->validate($request, [
                'level' => 'required',
                'institution' => 'required',
                'year' => 'required',
                'position' => 'required',
            ]);

            $level = $request->level;

            if ($level == "School" || $level == "College" || $level == "Diploma" || $level == "Bachelors") {
                $bachelor_year = NULL; $bachelor_institution = NULL; $bachelor_subject = NULL; $bachelor_cgpa = NULL;
                
                if ($level == "School") {
                    $this->validate($request, [
                        'class_degree_sch' => 'required'
                    ],[
                        'class_degree_sch.required' => 'The "Class" field is mandatory!',
                    ]);
                    $degree_level = $request->class_degree_sch;
                    $ssc_year = NULL; $ssc_institution = NULL; $ssc_gpa = NULL; $hsc_year = NULL; $hsc_institution = NULL; $hsc_gpa = NULL;
                } else if ($level == "College") {
                    $this->validate($request, [
                        'class_degree_col' => 'required'
                    ],[
                        'class_degree_col.required' => 'The "Class" field is mandatory!',
                    ]);
                    $degree_level = $request->class_degree_col;
                    $ssc_year = $request->ssc_year; $ssc_institution = $request->ssc_institution; $ssc_gpa = $request->ssc_gpa; $hsc_year = NULL; $hsc_institution = NULL; $hsc_gpa = NULL;
                } else if ($level == "Diploma") {
                    $degree_level = NULL;
                    $ssc_year = $request->ssc_year; $ssc_institution = $request->ssc_institution; $ssc_gpa = $request->ssc_gpa; $hsc_year = NULL; $hsc_institution = NULL; $hsc_gpa = NULL;
                } else if ($level == "Bachelors") {
                    $this->validate($request, [
                        'class_degree_uni' => 'required'
                    ],[
                        'class_degree_uni.required' => 'The "Degree Year" field is mandatory!',
                    ]);
                    $degree_level = $request->class_degree_uni;
                    $ssc_year = $request->ssc_year; $ssc_institution = $request->ssc_institution; $ssc_gpa = $request->ssc_gpa; 
                    $hsc_year = $request->hsc_year; $hsc_institution = $request->hsc_institution; $hsc_gpa = $request->hsc_gpa;
                }

            } else {
                $this->validate($request, [
                    'class_degree_uni' => 'required'
                ],[
                    'class_degree_uni.required' => 'The "Degree Year" field is mandatory!',
                ]);
                $degree_level = $request->class_degree_uni;
                $ssc_year = $request->ssc_year; $ssc_institution = $request->ssc_institution; $ssc_gpa = $request->ssc_gpa; 
                $hsc_year = $request->hsc_year; $hsc_institution = $request->hsc_institution; $hsc_gpa = $request->hsc_gpa;

                $bachelor_year = $request->bachelor_year;
                $bachelor_institution = $request->bachelor_institution;
                $bachelor_subject = $request->bachelor_subject;
                $bachelor_cgpa = $request->bachelor_cgpa;
            }

            // Handle degree record - update existing or create new
            $degrees_id = $request->degrees_id;
            
            if ($degrees_id) {
                $degree = Degree::find($degrees_id);
            } else {
                $degree = new Degree();
                $degree->student_id = $student->id;
            }
            
            if ($degree) {
                $degree->level = $request->level;
                $degree->class_degree = $degree_level;
                $degree->institution = $request->institution;
                $degree->position = $request->position;
                $degree->marks_cgpa = $request->marks_cgpa;
                $degree->semester = $request->semester;
                $degree->year = $request->year;

                $degree->ssc_year = $ssc_year;
                $degree->ssc_institution = $ssc_institution;
                $degree->ssc_gpa = $ssc_gpa;
                $degree->hsc_year = $hsc_year;
                $degree->hsc_institution = $hsc_institution;
                $degree->hsc_gpa = $hsc_gpa;
                $degree->bachelor_year = $bachelor_year;
                $degree->bachelor_institution = $bachelor_institution;
                $degree->bachelor_subject = $bachelor_subject;
                $degree->bachelor_cgpa = $bachelor_cgpa;

                $degree->save();
            }
        } // Close the academic validation if statement


        $achievements = Achievement::where("student_id", $student_id)->get();
        foreach ($achievements as $achievement) {
            $achievement->delete();
        }
        $achievement_input = request('achievement');
        if ($achievement_input) {
            $student_achievement = collect();
            for ($i = 0; $i < count($achievement_input); $i++) {
                $achievement = new Achievement();
                $achievement->achievement = $achievement_input[$i];

                $student_achievement->push($achievement);
            }
            $student->achievements()->saveMany($student_achievement);
        }


        // Address validation - only validate if address fields are provided
        if ($request->filled('division_present') || $request->filled('district_present') || 
            $request->filled('upazila_present') || $request->filled('area_present')) {
            $this->validate($request, [
                'division_present' => 'required',
                'district_present' => 'required', 
                'upazila_present' => 'required',
                'area_present' => 'required',
            ]);

            // Process present address
            $present_address_id = $request->present_address_id;
            if ($present_address_id) {
                $address = Address::find($present_address_id);
                if ($address) {
                    $address->division = $request->division_present;
                    $address->district = $request->district_present;
                    $address->upazila = $request->upazila_present;
                    $address->area = $request->area_present;
                    $address->same_as_present = $request->has('same_as_present');
                    $address->status = "ACTIVE";
                    $address->save();
                }
            }

            // Process permanent address
            $permanent_address_id = $request->permanent_address_id;
            $same_as_present = $request->has('same_as_present');
            if ($same_as_present == 1) {
                if ($permanent_address_id) {
                    $student->address()->where("id", $permanent_address_id)->delete();
                }
            } else if ($same_as_present == NULL) {
                if ($permanent_address_id) {
                    $permanent_address = Address::find($permanent_address_id);
                    if ($permanent_address) {
                        $permanent_address->division = $request->division_permanent;
                        $permanent_address->district = $request->district_permanent;
                        $permanent_address->upazila = $request->upazila_permanent;
                        $permanent_address->area = $request->area_permanent;
                        $permanent_address->address_type = "PERMANENT";
                        $permanent_address->same_as_present = $request->has('same_as_present');
                        $permanent_address->status = "ACTIVE";
                        $student->address()->save($permanent_address);
                    }
                } else {
                    $permanent_address = new Address();
                    $permanent_address->division = $request->division_permanent;
                    $permanent_address->district = $request->district_permanent;
                    $permanent_address->upazila = $request->upazila_permanent;
                    $permanent_address->area = $request->area_permanent;
                    $permanent_address->address_type = "PERMANENT";
                    $permanent_address->same_as_present = $request->has('same_as_present');
                    $permanent_address->status = "ACTIVE";
                    $student->address()->save($permanent_address);
                }
            }
        }

        return redirect()->route('student_profile', ['student_id' => $student->id])->with('success', 'Profile updated successfully');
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
}
