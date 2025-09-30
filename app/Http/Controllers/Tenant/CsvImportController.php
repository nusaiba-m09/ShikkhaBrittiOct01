<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\Address;
use App\Models\ApprovedApplication;
use App\Models\Mentor;
use App\Models\Scholarship;
use App\Models\Student;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class CsvImportController extends Controller
{
    /**
     * Show the CSV import form
     */
    public function index()
    {
        $scholarships = Scholarship::where('is_delete', 0)->get();
        $mentors = Mentor::with('user')->get();
        
        return view('tenant.csv_import.index', [
            'scholarships' => $scholarships,
            'mentors' => $mentors,
        ]);
    }

    /**
     * Download CSV template
     */
    public function downloadTemplate()
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="scholarship_applicants_template.csv"',
        ];

        $callback = function() {
            $file = fopen('php://output', 'w');
            
            // CSV Headers
            fputcsv($file, [
                'Student ID (SID)',
                'Student Name',
                'Email (Optional)',
                'Phone',
                'Date of Birth (YYYY-MM-DD)',
                'Gender (Male/Female/Other)',
                'Father Name',
                'Father Profession',
                'Mother Name',
                'Mother Profession',
                'Siblings (Comma separated)',
                'Aim in Life',
                'Reference Name',
                'Reference Profession',
                'Reference Phone',
                'Family Income',
                'Income Source',
                'Other Scholarship',
                'Reason for Scholarship',
                'Present Address - Division',
                'Present Address - District',
                'Present Address - Upazila',
                'Present Address - Area',
                'Permanent Address - Division',
                'Permanent Address - District',
                'Permanent Address - Upazila',
                'Permanent Address - Area',
                'Same as Present Address (Yes/No)',
                'Scholarship ID',
                'Approved Amount',
                'Approval Cost',
                'From Date (YYYY-MM-DD)',
                'To Date (YYYY-MM-DD)',
                'Mentor ID',
                'Pay To (STUDENT/MENTOR)',
                'Account Number',
                'Bank Name',
                'Branch Name',
                'Account Type (Savings/Current)',
                'Account Status (ACTIVE/INACTIVE)'
            ]);

            // Sample data row
            fputcsv($file, [
                'STU001',
                'John Doe',
                'john.doe@email.com',
                '01712345678',
                '2000-01-15',
                'Male',
                'Robert Doe',
                'Teacher',
                'Jane Doe',
                'Housewife',
                'Sister: Mary Doe, Brother: Tom Doe',
                'To become a successful engineer',
                'Dr. Smith',
                'Professor',
                '01812345678',
                '50000',
                'Business',
                'None',
                'Financial need and academic excellence',
                'Dhaka',
                'Dhaka',
                'Gulshan',
                'Gulshan-1',
                'Dhaka',
                'Dhaka',
                'Gulshan',
                'Gulshan-1',
                'Yes',
                '1',
                '5000.00',
                '500.00',
                '2025-01-01',
                '2025-12-31',
                '1',
                'STUDENT',
                '1234567890',
                'Sonali Bank',
                'Gulshan Branch',
                'Savings',
                'ACTIVE'
            ]);

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Process CSV import
     */
    public function import(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:2048',
            'scholarship_id' => 'required|exists:scholarships,id',
            'default_mentor_id' => 'nullable|exists:mentors,id',
        ]);

        $file = $request->file('csv_file');
        $scholarshipId = $request->scholarship_id;
        $defaultMentorId = $request->default_mentor_id;

        $results = [
            'success' => 0,
            'errors' => [],
            'warnings' => []
        ];

        // Read CSV file
        $handle = fopen($file->getPathname(), 'r');
        $headers = fgetcsv($handle); // Skip header row
        
        $rowNumber = 1;
        
        DB::beginTransaction();
        
        try {
            while (($data = fgetcsv($handle)) !== false) {
                $rowNumber++;
                
                // Skip empty rows
                if (empty(array_filter($data))) {
                    continue;
                }

                // Map CSV data to fields
                $studentData = $this->mapCsvData($data, $headers);
                
                // Validate student data
                $validation = $this->validateStudentData($studentData);
                
                if ($validation->fails()) {
                    $results['errors'][] = "Row {$rowNumber}: " . implode(', ', $validation->errors()->all());
                    continue;
                }

                // Create student and related data
                $importResult = $this->createStudentWithRelations($studentData, $scholarshipId, $defaultMentorId, $rowNumber);
                
                if ($importResult['success']) {
                    $results['success']++;
                } else {
                    $results['errors'][] = "Row {$rowNumber}: " . $importResult['error'];
                }
            }
            
            fclose($handle);
            
            if (empty($results['errors'])) {
                DB::commit();
                return redirect()->back()->with('success', "Successfully imported {$results['success']} scholarship applicants!");
            } else {
                DB::rollback();
                return redirect()->back()->withErrors($results['errors'])->withInput();
            }
            
        } catch (\Exception $e) {
            DB::rollback();
            fclose($handle);
            return redirect()->back()->withErrors(['error' => 'Import failed: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Map CSV data to structured array
     */
    private function mapCsvData($data, $headers)
    {
        $mapped = [];
        
        foreach ($headers as $index => $header) {
            if (isset($data[$index])) {
                $mapped[trim($header)] = trim($data[$index]);
            }
        }
        
        return $mapped;
    }

    /**
     * Validate student data
     */
    private function validateStudentData($data)
    {
        return Validator::make($data, [
            'Student ID (SID)' => 'required|string|max:255',
            'Student Name' => 'required|string|max:255',
            'Phone' => 'required|string|max:20',
            'Gender' => 'required|in:Male,Female,Other',
            'Father Name' => 'required|string|max:255',
            'Mother Name' => 'required|string|max:255',
            'Scholarship ID' => 'required|exists:scholarships,id',
            'Approved Amount' => 'required|numeric|min:0',
            'Approval Cost' => 'required|numeric|min:0',
            'From Date (YYYY-MM-DD)' => 'required|date',
            'To Date (YYYY-MM-DD)' => 'required|date|after:From Date (YYYY-MM-DD)',
            'Pay To' => 'required|in:STUDENT,MENTOR',
        ]);
    }

    /**
     * Create student with all related data
     */
    private function createStudentWithRelations($data, $scholarshipId, $defaultMentorId, $rowNumber)
    {
        try {
            // Check if student already exists
            $existingStudent = Student::where('sid', $data['Student ID (SID)'])->first();
            if ($existingStudent) {
                return ['success' => false, 'error' => 'Student with SID already exists'];
            }

            // Create user account if email provided
            $userId = null;
            if (!empty($data['Email (Optional)'])) {
                $user = User::create([
                    'name' => $data['Student Name'],
                    'email' => $data['Email (Optional)'],
                    'password' => Hash::make(Str::random(12)),
                    'role' => 'student',
                ]);
                $userId = $user->id;
            }

            // Create student
            $student = Student::create([
                'user_id' => $userId,
                'sid' => $data['Student ID (SID)'],
                'name' => $data['Student Name'],
                'email' => $data['Email (Optional)'] ?? null,
                'phone' => $data['Phone'],
                'dob' => !empty($data['Date of Birth (YYYY-MM-DD)']) ? $data['Date of Birth (YYYY-MM-DD)'] : null,
                'father_name' => $data['Father Name'],
                'father_profession' => $data['Father Profession'] ?? null,
                'mother_name' => $data['Mother Name'],
                'mother_profession' => $data['Mother Profession'] ?? null,
                'siblings' => $data['Siblings (Comma separated)'] ?? null,
                'aim_in_life' => $data['Aim in Life'] ?? null,
                'gender' => $data['Gender'],
                'same_as_parmanent' => strtolower($data['Same as Present Address (Yes/No)']) === 'yes',
                'reference_name' => $data['Reference Name'] ?? null,
                'reference_profession' => $data['Reference Profession'] ?? null,
                'reference_phone' => $data['Reference Phone'] ?? null,
                'family_income' => $data['Family Income'] ?? null,
                'income_source' => $data['Income Source'] ?? null,
                'other_scholarship' => $data['Other Scholarship'] ?? null,
                'reason' => $data['Reason for Scholarship'] ?? null,
            ]);

            // Create present address
            if (!empty($data['Present Address - Division'])) {
                $student->address()->create([
                    'division' => $data['Present Address - Division'],
                    'district' => $data['Present Address - District'] ?? null,
                    'upazila' => $data['Present Address - Upazila'] ?? null,
                    'area' => $data['Present Address - Area'] ?? null,
                    'address_type' => 'PRESENT',
                    'addressable_type' => Student::class,
                    'addressable_id' => $student->id,
                ]);
            }

            // Create permanent address
            if (!empty($data['Permanent Address - Division'])) {
                $student->address()->create([
                    'division' => $data['Permanent Address - Division'],
                    'district' => $data['Permanent Address - District'] ?? null,
                    'upazila' => $data['Permanent Address - Upazila'] ?? null,
                    'area' => $data['Permanent Address - Area'] ?? null,
                    'address_type' => 'PERMANENT',
                    'addressable_type' => Student::class,
                    'addressable_id' => $student->id,
                ]);
            }

            // Create account
            $account = Account::create([
                'accountable_type' => Student::class,
                'accountable_id' => $student->id,
                'account_number' => $data['Account Number'] ?? null,
                'bank_name' => $data['Bank Name'] ?? null,
                'branch_name' => $data['Branch Name'] ?? null,
                'account_type' => $data['Account Type (Savings/Current)'] ?? 'Savings',
                'account_status' => $data['Account Status (ACTIVE/INACTIVE)'] ?? 'ACTIVE',
            ]);

            // Create approved application
            $approvedApplication = ApprovedApplication::create([
                'tenant_id' => session('tenant_id'),
                'student_id' => $student->id,
                'scholarship_id' => $scholarshipId,
                'approved_amount' => $data['Approved Amount'],
                'approved_cost' => $data['Approval Cost'],
                'from_date' => $data['From Date (YYYY-MM-DD)'],
                'to_date' => $data['To Date (YYYY-MM-DD)'],
                'approval_date' => now(),
                'approved_by' => Auth::user()->name,
                'account_id' => $account->id,
            ]);

            // Attach student to scholarship
            $student->scholarships()->attach($scholarshipId, [
                'is_approve' => 1
            ]);

            return ['success' => true];

        } catch (\Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
}