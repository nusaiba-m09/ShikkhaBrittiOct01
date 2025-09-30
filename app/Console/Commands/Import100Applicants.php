<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Role;
use App\Models\User;
use App\Models\Student;
use App\Models\Address;
use App\Models\Account;
use App\Models\Degree;
use App\Models\Scholarship;
use App\Models\ApprovedApplication;
use App\Models\MonthlyStatement;
use App\Models\Achievement;
use App\Models\AdminAlert;
use App\Services\ExcelImportService;

class Import100Applicants extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:applicants 
                            {--file= : Path to Excel file}
                            {--batch-size=20 : Number of records to process in each batch}
                            {--dry-run : Validate data without importing}
                            {--tenant-id= : Specific tenant ID to use}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import 100 new scholarship applicants from Excel file';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('🚀 IMPORT 100 NEW SCHOLARSHIP APPLICANTS');
        $this->info('=' . 50);
        
        try {
            // Start timing
            $startTime = microtime(true);
            
            // Get options
            $filePath = $this->option('file') ?: '/workspace/HB_SB_DB_cleaned_nodup_full.xlsx';
            $batchSize = (int) $this->option('batch-size');
            $dryRun = $this->option('dry-run');
            $tenantId = $this->option('tenant-id');
            
            $this->info("📁 File: {$filePath}");
            $this->info("📊 Batch Size: {$batchSize}");
            $this->info("🔍 Dry Run: " . ($dryRun ? 'Yes' : 'No'));
            
            // Ensure student role exists (case-insensitive compatibility)
            if (!Role::where('name', 'student')->exists() && !Role::where('name', 'STUDENT')->exists()) {
                Role::findOrCreate('student');
            }
            
            // Validate file exists
            if (!file_exists($filePath)) {
                $this->error("❌ Excel file not found: {$filePath}");
                return 1;
            }
            
            // Initialize Excel service
            $excelService = new ExcelImportService();
            
            // Read and validate Excel data
            $this->info("\n📖 Reading Excel file...");
            $excelData = $excelService->readExcelFile($filePath);
            
            $this->info("✅ Excel file read successfully");
            $this->info("   📊 Total Records: {$excelData['total_rows']}");
            $this->info("   📊 Total Columns: {$excelData['total_columns']}");
            
            // Validate data
            $this->info("\n🔍 Validating data...");
            $validation = $excelService->validateData($excelData);
            
            if (!$validation['valid']) {
                $this->error("❌ Critical validation errors found:");
                foreach ($validation['errors'] as $error) {
                    $this->error("   {$error}");
                }
                return 1;
            }
            
            if (count($validation['warnings']) > 0) {
                $this->warn("⚠️  Validation warnings (non-critical):");
                foreach ($validation['warnings'] as $warning) {
                    $this->warn("   {$warning}");
                }
            }
            
            $this->info("✅ Data validation passed");
            
            // Transform data
            $this->info("\n🔄 Transforming data...");
            $transformedData = $excelService->transformData($excelData);
            $this->info("✅ Data transformation completed");
            
            // Generate summary
            $summary = $excelService->generateImportSummary($excelData, $validation);
            $this->displayDataSummary($summary);
            
            // Check if this is a dry run
            if ($dryRun) {
                $this->info("\n🔍 DRY RUN COMPLETED - No data imported");
                $this->info("✅ Data is ready for import");
                return 0;
            }
            
            // Confirm import
            if (!$this->confirm('Do you want to proceed with the import?', true)) {
                $this->info('❌ Import cancelled by user');
                return 0;
            }
            
            // Get tenant ID
            if (!$tenantId) {
                $tenantId = $this->getTenantId();
                if (!$tenantId) {
                    $this->error('❌ No valid tenant found. Please set up tenant first.');
                    return 1;
                }
            }
            
            $this->info("✅ Using tenant ID: {$tenantId}");
            
            // Start import process
            $this->info("\n🚀 Starting import process...");
            
            // Begin transaction
            DB::beginTransaction();
            
            try {
                $importResult = $this->processImport($transformedData, $tenantId, $batchSize);
                
                // Commit transaction
                DB::commit();
                
                // Calculate execution time
                $executionTime = microtime(true) - $startTime;
                
                // Display success message
                $this->info("\n🎉 IMPORT COMPLETED SUCCESSFULLY!");
                $this->info("=" . 50);
                $this->info("📊 Records Processed: {$importResult['processed']}");
                $this->info("👥 Users Created: {$importResult['users_created']}");
                $this->info("🎓 Students Created: {$importResult['students_created']}");
                $this->info("🏠 Addresses Created: {$importResult['addresses_created']}");
                $this->info("🏦 Bank Accounts Created: {$importResult['accounts_created']}");
                $this->info("📚 Academic Records Created: {$importResult['degrees_created']}");
                $this->info("💰 Scholarship Assignments: {$importResult['scholarships_assigned']}");
                $this->info("⏱️  Execution Time: " . number_format($executionTime, 2) . " seconds");
                
                // Log success
                Log::info("Import completed successfully", $importResult);
                
                return 0;
                
            } catch (\Exception $e) {
                // Rollback transaction
                DB::rollBack();
                
                $this->error("❌ Import failed: " . $e->getMessage());
                $this->error("🔄 Rolling back all changes...");
                
                // Log error
                Log::error("Import failed", [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
                
                return 1;
            }
            
        } catch (\Exception $e) {
            $this->error("❌ Fatal error: " . $e->getMessage());
            Log::error("Import fatal error", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return 1;
        }
    }
    
    /**
     * Process the import
     */
    private function processImport($data, $tenantId, $batchSize)
    {
        $totalRecords = count($data);
        $processed = 0;
        $usersCreated = 0;
        $studentsCreated = 0;
        $addressesCreated = 0;
        $accountsCreated = 0;
        $degreesCreated = 0;
        $scholarshipsAssigned = 0;
        
        // Process in batches
        foreach (array_chunk($data, $batchSize) as $batchIndex => $batch) {
            $this->info("🔄 Processing batch " . ($batchIndex + 1) . " of " . ceil($totalRecords / $batchSize));
            
            foreach ($batch as $record) {
                $result = $this->processRecord($record, $tenantId);
                
                $usersCreated += $result['user_created'] ? 1 : 0;
                $studentsCreated += $result['student_created'] ? 1 : 0;
                $addressesCreated += $result['addresses_created'];
                $accountsCreated += $result['account_created'] ? 1 : 0;
                $degreesCreated += $result['degree_created'] ? 1 : 0;
                $scholarshipsAssigned += $result['scholarship_assigned'] ? 1 : 0;
                
                $processed++;
                
                if ($processed % 10 == 0) {
                    $this->info("   ✅ Processed {$processed}/{$totalRecords} records");
                }
            }
            
            // Clear memory between batches
            gc_collect_cycles();
        }
        
        return [
            'processed' => $processed,
            'users_created' => $usersCreated,
            'students_created' => $studentsCreated,
            'addresses_created' => $addressesCreated,
            'accounts_created' => $accountsCreated,
            'degrees_created' => $degreesCreated,
            'scholarships_assigned' => $scholarshipsAssigned
        ];
    }
    
    /**
     * Process a single record
     */
    private function processRecord($record, $tenantId)
    {
        $result = [
            'user_created' => false,
            'student_created' => false,
            'addresses_created' => 0,
            'account_created' => false,
            'degree_created' => false,
            'scholarship_assigned' => false
        ];
        
        // 1. Create User Account
        $user = $this->createUser($record, $tenantId);
        $result['user_created'] = true;
        
        // 2. Create Student Profile
        $student = $this->createStudent($record, $user->id);
        $result['student_created'] = true;
        
        // 3. Create Addresses
        $this->createAddresses($record, $student->id);
        $result['addresses_created'] = 2; // Present + Permanent
        
        // 4. Create Academic Information
        $this->createAcademicInfo($record, $student->id);
        $result['degree_created'] = true;
        
        // 5. Create Bank Account
        $account = $this->createBankAccount($record, $student->id);
        $result['account_created'] = true;
        
        // 6. Assign Scholarship
        $this->assignScholarship($record, $student->id, $tenantId, $account ? $account->id : null);
        $result['scholarship_assigned'] = true;
        
        // 7. Create Additional Records
        $this->createAdditionalRecords($record, $student->id);
        
        return $result;
    }
    
    /**
     * Create user account
     */
    private function createUser($record, $tenantId)
    {
        // Normalize phone to digits-only and ensure uniqueness using numeric suffix
        $basePhone = $this->normalizePhoneDigits($record['Student Phone'] ?? '');
        if (strlen($basePhone) < 8) {
            $basePhone = '017' . now()->format('mdHis');
        }
        $phone = $this->generateUniqueNumericPhone($basePhone);
        
        // Resolve email uniqueness: nullify if already taken
        $email = $record['Student Email'] ?: null;
        if ($email && DB::table('users')->where('email', $email)->exists()) {
            $email = null;
        }
        
        $userData = [
            'tenant_id' => $tenantId,
            'name' => $record['Student Name'],
            'email' => $email,
            'phone' => $phone,
            'photo_url' => $record['Photo URL'] ?: null,
            'password' => 'student123', // Default password (legacy plain text)
            'user_type' => 'student'
        ];
        // Only set DOB if users.dob exists in current schema
        if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'dob')) {
            $userData['dob'] = $record['Student DOB'] ?: null;
        }
        
        $user = User::create($userData);
        
        // Assign student role (fallback if uppercase exists)
        if (Role::where('name', 'student')->exists()) {
            $user->assignRole('student');
        } elseif (Role::where('name', 'STUDENT')->exists()) {
            $user->assignRole('STUDENT');
        } else {
            $user->assignRole('student');
        }
        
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
            'phone' => optional(User::find($userId))->phone,
            'dob' => $record['Student DOB'] ?: null,
            'gender' => $record['Gender'] ?: $this->inferGenderFromName($record['Student Name']),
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
            'level' => $record['Academic Level'] ?: null,
            'class_degree' => $record['Class/Degree'] ?: null,
            'institution' => $record['Institution'] ?: null,
            'position' => $record['Position'] ?: null,
            'marks_cgpa' => $record['Marks/CGPA'] ?: null,
            'semester' => $record['Semester'] ?: null,
            'year' => $record['Year'] ?: null
        ]);
    }
    
    /**
     * Create bank account
     */
    private function createBankAccount($record, $studentId)
    {
        $account = Account::create([
            'accountable_id' => $studentId,
            'accountable_type' => 'App\\Models\\Student',
            'account_title' => $record['Bank Account Title'] ?: $record['Student Name'],
            'account_type' => $record['Bank Account Type'] ?: 'bKash',
            'account_number' => $record['Bank Account Number'] ?: null,
            'bank_name' => $record['Bank Name'] ?: null,
            'branch_name' => $record['Branch Name'] ?: null,
            'account_status' => 'ACTIVE'
        ]);
        return $account;
    }
    
    /**
     * Assign scholarship to student
     */
    private function assignScholarship($record, $studentId, $tenantId, $accountId = null)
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
            
            $approvedAmount = $record['Monthly Amount'] ?: $scholarship->amount;
            
            // Create approved application (handle column name differences)
            $appData = [
                'tenant_id' => $tenantId,
                'student_id' => $studentId,
                'scholarship_id' => $scholarship->id,
                'approved_amount' => $approvedAmount,
                'from_date' => now(),
                'to_date' => now()->addYear(),
                'approval_date' => now(),
                'approved_by' => 'System Import',
                'account_id' => $accountId
            ];
            if (\Illuminate\Support\Facades\Schema::hasColumn('approved_applications', 'approved_cost')) {
                $appData['approved_cost'] = 0;
            } else {
                $appData['approval_cost'] = 0;
            }
            ApprovedApplication::create($appData);
            
            // Create monthly statement compatible with admin_shikkha
            $ms = [
                'student_id' => $studentId,
                'scholarship_id' => $scholarship->id,
                'approved_amount' => $approvedAmount,
            ];
            if (\Illuminate\Support\Facades\Schema::hasColumn('monthly_statements', 'approval_cost')) {
                $ms['approval_cost'] = 0;
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn('monthly_statements', 'month_year')) {
                $ms['month_year'] = now()->format('Y-m-d');
            } elseif (\Illuminate\Support\Facades\Schema::hasColumn('monthly_statements', 'month')) {
                $ms['month'] = now()->format('Y-m');
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn('monthly_statements', 'status')) {
                $ms['status'] = 'PENDING';
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn('monthly_statements', 'account_id')) {
                $ms['account_id'] = $accountId;
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn('monthly_statements', 'id')) {
                $nextId = DB::table('monthly_statements')->max('id');
                $ms['id'] = (int)($nextId ?? 0) + 1;
            }
            DB::table('monthly_statements')->insert($ms);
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
                'achievement' => $record['Achievements']
            ]);
        }
        
        // Create admin alert for new student (only if table exists in this DB)
        if (\Illuminate\Support\Facades\Schema::hasTable('admin_alerts')) {
            AdminAlert::create([
                'student_id' => $studentId,
                'alert_type' => 'DOCUMENT_MISSING',
                'priority' => 'MEDIUM',
                'title' => 'New Student Imported',
                'message' => 'New student profile created during import process',
                'action_required' => false,
                'status' => 'PENDING',
                'deadline' => now()->addDays(7)
            ]);
        }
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
     * Get tenant ID
     */
    private function getTenantId()
    {
        $tenant = DB::table('tenants')->first();
        return $tenant ? $tenant->id : 1;
    }
    
    /**
     * Display data summary
     */
    private function displayDataSummary($summary)
    {
        $this->info("\n📊 DATA SUMMARY");
        $this->info("=" . 30);
        $this->info("Total Records: {$summary['file_info']['total_records']}");
        $this->info("Total Columns: {$summary['file_info']['total_columns']}");
        $this->info("Records with Email: {$summary['data_quality']['records_with_email']}");
        $this->info("Records with Phone: {$summary['data_quality']['records_with_phone']}");
        $this->info("Records with Complete Address: {$summary['data_quality']['records_with_complete_address']}");
        
        if (count($summary['validation']['warnings']) > 0) {
            $this->warn("Warnings: {$summary['validation']['warning_count']}");
        }
    }

    private function inferGenderFromName($fullName)
    {
        if (!$fullName) {
            return null;
        }
        $name = Str::lower($fullName);
        
        // Strong female indicators
        $femaleIndicators = [
            'begum', 'khatun', 'sultana', 'parvin', 'parveen', 'akter', 'akhter', 'jahanara', 'suraiya', 'umme', 'fatema', 'fatima', 'ayesha', 'nurjahan', 'mariam', 'maria', 'rani', 'mim', 'mithi', 'mitu', 'tania', 'laboni'
        ];
        foreach ($femaleIndicators as $needle) {
            if (Str::contains($name, $needle)) {
                return 'Female';
            }
        }
        
        // Strong male indicators
        $maleIndicators = [
            'md.', 'mohammad', 'mohammed', 'muhammad', 'hossain', 'uddin', 'hasan', 'ali', 'kabir', 'rahman', 'islam', 'ahmed', 'ahmad', 'khan', 'sarkar', 'sheikh'
        ];
        foreach ($maleIndicators as $needle) {
            if (Str::contains($name, $needle)) {
                return 'Male';
            }
        }
        
        // Prefix-based heuristics
        if (Str::startsWith($name, ['mr ', 'mr.', 'md ', 'md.'])) {
            return 'Male';
        }
        if (Str::startsWith($name, ['mrs ', 'mrs.', 'ms ', 'ms.', 'miss '])) {
            return 'Female';
        }
        
        // Fallback: simple vowel-ending heuristic (very naive)
        $tokens = preg_split('/\s+/', trim($name));
        $firstName = $tokens ? $tokens[0] : $name;
        $lastChar = substr($firstName, -1);
        if (in_array($lastChar, ['a', 'e', 'i'])) {
            return 'Female';
        }
        
        return 'Male';
    }
    
    private function normalizePhoneDigits($phone)
    {
        return preg_replace('/\D+/', '', (string) $phone) ?? '';
    }

    private function generateUniqueNumericPhone($basePhone)
    {
        $candidate = $basePhone;
        $counter = 0;
        while (User::where('phone', $candidate)->exists()) {
            $counter++;
            $suffix = str_pad((string) $counter, 2, '0', STR_PAD_LEFT);
            $candidate = $basePhone . $suffix;
        }
        return $candidate;
    }
}