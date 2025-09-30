<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Student;
use App\Models\Address;
use App\Models\Account;
use App\Models\Degree;
use App\Models\Scholarship;
use App\Models\ApprovedApplication;
use App\Models\MonthlyStatement;
use App\Models\Achievement;
use App\Models\Document;
use App\Models\AdminAlert;
use App\Models\AcademicMilestone;

class Import100ApplicantsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->command->info('🚀 Starting import of 100 new scholarship applicants...');
        
        // Start transaction for rollback capability
        DB::beginTransaction();
        
        try {
            // Set tenant ID for multi-tenant system
            $tenantId = $this->getTenantId();
            if (!$tenantId) {
                throw new \Exception('No valid tenant found. Please set up tenant first.');
            }
            
            $this->command->info("✅ Using tenant ID: {$tenantId}");
            
            // Read Excel data
            $excelData = $this->readExcelData();
            if (empty($excelData)) {
                throw new \Exception('No data found in Excel file or file is empty.');
            }
            
            $this->command->info("📊 Found " . count($excelData) . " records to import");
            
            // Process records in batches
            $batchSize = 20;
            $totalRecords = count($excelData);
            $processed = 0;
            
            foreach (array_chunk($excelData, $batchSize) as $batchIndex => $batch) {
                $this->command->info("🔄 Processing batch " . ($batchIndex + 1) . " of " . ceil($totalRecords / $batchSize));
                
                foreach ($batch as $record) {
                    $this->processRecord($record, $tenantId);
                    $processed++;
                    
                    if ($processed % 10 == 0) {
                        $this->command->info("   ✅ Processed {$processed}/{$totalRecords} records");
                    }
                }
                
                // Clear memory between batches
                gc_collect_cycles();
            }
            
            // Commit transaction
            DB::commit();
            
            $this->command->info("🎉 SUCCESS! Imported {$processed} new scholarship applicants");
            $this->generateImportReport();
            
        } catch (\Exception $e) {
            // Rollback transaction on error
            DB::rollBack();
            $this->command->error("❌ Import failed: " . $e->getMessage());
            $this->command->error("🔄 Rolling back all changes...");
            throw $e;
        }
    }
    
    /**
     * Get tenant ID for multi-tenant system
     */
    private function getTenantId()
    {
        // Try to get tenant ID from session or default to first available
        $tenant = DB::table('tenants')->first();
        return $tenant ? $tenant->id : 1; // Default to 1 if no tenant found
    }
    
    /**
     * Read Excel data using ExcelImportService
     */
    private function readExcelData()
    {
        try {
            $excelService = new \App\Services\ExcelImportService();
            $filePath = storage_path('app/HB_SB_DB_cleaned_nodup_full.xlsx');
            
            // If file not in storage, try workspace path
            if (!file_exists($filePath)) {
                $filePath = '/workspace/HB_SB_DB_cleaned_nodup_full.xlsx';
            }
            
            if (!file_exists($filePath)) {
                throw new \Exception('Excel file not found. Please ensure HB_SB_DB_cleaned_nodup_full.xlsx is available.');
            }
            
            $this->command->info("📁 Reading Excel file: {$filePath}");
            
            // Read Excel data
            $excelData = $excelService->readExcelFile($filePath);
            
            // Validate data
            $validation = $excelService->validateData($excelData);
            
            if (!$validation['valid']) {
                $this->command->warn("⚠️  Data validation warnings:");
                foreach ($validation['errors'] as $error) {
                    $this->command->warn("   ❌ {$error}");
                }
                foreach ($validation['warnings'] as $warning) {
                    $this->command->warn("   ⚠️  {$warning}");
                }
                
                if (count($validation['errors']) > 0) {
                    throw new \Exception('Critical validation errors found. Please fix before proceeding.');
                }
            }
            
            // Transform data
            $transformedData = $excelService->transformData($excelData);
            
            // Generate summary
            $summary = $excelService->generateImportSummary($excelData, $validation);
            $this->command->info("📊 Data Summary:");
            $this->command->info("   Total Records: {$summary['file_info']['total_records']}");
            $this->command->info("   Total Columns: {$summary['file_info']['total_columns']}");
            $this->command->info("   Records with Email: {$summary['data_quality']['records_with_email']}");
            $this->command->info("   Records with Phone: {$summary['data_quality']['records_with_phone']}");
            $this->command->info("   Records with Complete Address: {$summary['data_quality']['records_with_complete_address']}");
            
            return $transformedData;
            
        } catch (\Exception $e) {
            throw new \Exception('Error reading Excel file: ' . $e->getMessage());
        }
    }
    
    /**
     * Process a single record
     */
    private function processRecord($record, $tenantId)
    {
        // 1. Create User Account
        $user = $this->createUser($record, $tenantId);
        
        // 2. Create Student Profile
        $student = $this->createStudent($record, $user->id);
        
        // 3. Create Addresses
        $this->createAddresses($record, $student->id);
        
        // 4. Create Academic Information
        $this->createAcademicInfo($record, $student->id);
        
        // 5. Create Bank Account
        $this->createBankAccount($record, $student->id);
        
        // 6. Assign Scholarship
        $this->assignScholarship($record, $student->id, $tenantId);
        
        // 7. Create Additional Records
        $this->createAdditionalRecords($record, $student->id);
    }
    
    /**
     * Create user account
     */
    private function createUser($record, $tenantId)
    {
        // Generate unique phone number if duplicate exists
        $phone = $this->generateUniquePhone($record['Student Phone']);
        
        $user = User::create([
            'tenant_id' => $tenantId,
            'name' => $record['Student Name'],
            'email' => $record['Student Email'] ?: null,
            'phone' => $phone,
            'dob' => $record['Student DOB'] ?: null,
            'photo_url' => $record['Photo URL'] ?: null,
            'password' => 'student123', // Default password
            'user_type' => 'student'
        ]);
        
        // Assign student role
        $user->assignRole('student');
        
        return $user;
    }
    
    /**
     * Create student profile
     */
    private function createStudent($record, $userId)
    {
        return Student::create([
            'user_id' => $userId,
            'sid' => $record['Student SID'] ?: $this->generateStudentSID(),
            'name' => $record['Student Name'],
            'email' => $record['Student Email'] ?: null,
            'phone' => $record['Student Phone'],
            'dob' => $record['Student DOB'] ?: null,
            'gender' => $record['Gender'] ?: null,
            'father_name' => $record['Father Name'] ?: null,
            'father_profession' => $record['Father Profession'] ?: null,
            'mother_name' => $record['Mother Name'] ?: null,
            'mother_profession' => $record['Mother Profession'] ?: null,
            'siblings' => $record['Siblings'] ?: null,
            'family_income' => $record['Family Income'] ?: null,
            'income_source' => $record['Income Source'] ?: null,
            'other_scholarship' => $record['Other Scholarships'] ?: null,
            'reason' => $record['Reason for Scholarship'] ?: null,
            'reference_name' => $record['Reference Name'] ?: null,
            'reference_profession' => $record['Reference Profession'] ?: null,
            'reference_phone' => $record['Reference Phone'] ?: null,
            'current_academic_level' => $record['Current Academic Level'] ?: null,
            'scholarship_status' => 'ACTIVE',
            'same_as_parmanent' => $this->checkSameAddress($record)
        ]);
    }
    
    /**
     * Create addresses (present and permanent)
     */
    private function createAddresses($record, $studentId)
    {
        // Present Address
        Address::create([
            'addressable_id' => $studentId,
            'addressable_type' => 'App\Models\Student',
            'division' => $record['Present Division'] ?: null,
            'district' => $record['Present District'] ?: null,
            'upazila' => $record['Present Upazila'] ?: null,
            'area' => $record['Present Area'] ?: null,
            'address_type' => 'PRESENT',
            'same_as_present' => false,
            'status' => 'ACTIVE'
        ]);
        
        // Permanent Address
        Address::create([
            'addressable_id' => $studentId,
            'addressable_type' => 'App\Models\Student',
            'division' => $record['Permanent Division'] ?: null,
            'district' => $record['Permanent District'] ?: null,
            'upazila' => $record['Permanent Upazila'] ?: null,
            'area' => $record['Permanent Area'] ?: null,
            'address_type' => 'PERMANENT',
            'same_as_present' => $this->checkSameAddress($record),
            'status' => 'ACTIVE'
        ]);
    }
    
    /**
     * Create academic information
     */
    private function createAcademicInfo($record, $studentId)
    {
        Degree::create([
            'student_id' => $studentId,
            'degree_title' => $record['Academic Level'] ?: null,
            'institution' => $record['Institution'] ?: null,
            'department' => $record['Class/Degree'] ?: null,
            'session' => $record['Year'] ?: null,
            'current_semester' => $record['Semester'] ?: null,
            'cgpa' => $record['Marks/CGPA'] ?: null
        ]);
    }
    
    /**
     * Create bank account
     */
    private function createBankAccount($record, $studentId)
    {
        Account::create([
            'accountable_id' => $studentId,
            'accountable_type' => 'App\Models\Student',
            'account_title' => $record['Bank Account Title'] ?: $record['Student Name'],
            'account_type' => $record['Bank Account Type'] ?: 'bKash',
            'account_number' => $record['Bank Account Number'] ?: null,
            'bank_name' => $record['Bank Name'] ?: null,
            'branch_name' => $record['Branch Name'] ?: null,
            'account_status' => 'ACTIVE'
        ]);
    }
    
    /**
     * Assign scholarship to student
     */
    private function assignScholarship($record, $studentId, $tenantId)
    {
        // Get appropriate scholarship based on academic level
        $scholarship = $this->getScholarshipByLevel($record['Current Academic Level'], $tenantId);
        
        if ($scholarship) {
            // Link student to scholarship
            DB::table('scholarship_student')->insert([
                'scholarship_id' => $scholarship->id,
                'student_id' => $studentId,
                'is_approve' => 1
            ]);
            
            // Create approved application
            ApprovedApplication::create([
                'tenant_id' => $tenantId,
                'student_id' => $studentId,
                'scholarship_id' => $scholarship->id,
                'approved_amount' => $record['Monthly Amount'] ?: $scholarship->amount,
                'approved_cost' => 0,
                'from_date' => now(),
                'to_date' => now()->addYear(),
                'approval_date' => now(),
                'approved_by' => 'System Import'
            ]);
            
            // Create monthly statement
            MonthlyStatement::create([
                'student_id' => $studentId,
                'scholarship_id' => $scholarship->id,
                'month' => now()->format('Y-m'),
                'amount' => $record['Monthly Amount'] ?: $scholarship->amount,
                'payment_status' => 'PENDING',
                'payment_date' => null
            ]);
        }
    }
    
    /**
     * Create additional records (achievements, documents, etc.)
     */
    private function createAdditionalRecords($record, $studentId)
    {
        // Create achievement if exists
        if (!empty($record['Achievements'])) {
            Achievement::create([
                'student_id' => $studentId,
                'achievement_title' => $record['Achievements'],
                'achievement_description' => 'Imported from Excel',
                'achievement_date' => now()
            ]);
        }
        
        // Create admin alert for new student
        AdminAlert::create([
            'student_id' => $studentId,
            'alert_type' => 'NEW_APPLICATION',
            'priority' => 'MEDIUM',
            'title' => 'New Student Imported',
            'message' => 'New student profile created during import process',
            'action_required' => false,
            'status' => 'PENDING',
            'deadline' => now()->addDays(7)
        ]);
    }
    
    /**
     * Generate unique phone number
     */
    private function generateUniquePhone($originalPhone)
    {
        $phone = $originalPhone;
        $counter = 1;
        
        while (User::where('phone', $phone)->exists()) {
            $phone = $originalPhone . '_' . $counter;
            $counter++;
        }
        
        return $phone;
    }
    
    /**
     * Generate unique student SID
     */
    private function generateStudentSID()
    {
        $prefix = 'ST';
        $counter = Student::count() + 1;
        return $prefix . str_pad($counter, 6, '0', STR_PAD_LEFT);
    }
    
    /**
     * Check if addresses are the same
     */
    private function checkSameAddress($record)
    {
        return ($record['Present Division'] == $record['Permanent Division'] &&
                $record['Present District'] == $record['Permanent District'] &&
                $record['Present Upazila'] == $record['Permanent Upazila'] &&
                $record['Present Area'] == $record['Permanent Area']);
    }
    
    /**
     * Get scholarship by academic level
     */
    private function getScholarshipByLevel($level, $tenantId)
    {
        $levelMapping = [
            'School' => 'School',
            'College' => 'College',
            'University' => 'University',
            'Masters' => 'Masters',
            'Diploma' => 'Diploma'
        ];
        
        $mappedLevel = $levelMapping[$level] ?? 'University';
        
        return Scholarship::where('tenant_id', $tenantId)
                         ->where('level', $mappedLevel)
                         ->where('status', 'Active')
                         ->first();
    }
    
    /**
     * Generate import report
     */
    private function generateImportReport()
    {
        $this->command->info("\n📊 IMPORT REPORT");
        $this->command->info("=" . 50);
        $this->command->info("Users created: " . User::count());
        $this->command->info("Students created: " . Student::count());
        $this->command->info("Addresses created: " . Address::count());
        $this->command->info("Bank accounts created: " . Account::count());
        $this->command->info("Academic records created: " . Degree::count());
        $this->command->info("Scholarship assignments: " . DB::table('scholarship_student')->count());
        $this->command->info("Approved applications: " . ApprovedApplication::count());
        $this->command->info("Monthly statements: " . MonthlyStatement::count());
        $this->command->info("Admin alerts: " . AdminAlert::count());
    }
}