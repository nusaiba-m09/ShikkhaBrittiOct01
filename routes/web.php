<?php

use App\Http\Controllers\Admin\ManagePermissionsController;
use App\Http\Controllers\Admin\ManageRolesController;
use App\Http\Controllers\Admin\ManageTenantsController;
use App\Http\Controllers\Admin\ManageUsersController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CommonControllers\DashboardController;
use App\Http\Controllers\CommonControllers\EditProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Tenant\ManageApplicationController;
use App\Http\Controllers\Tenant\TenantScholarshipController;
use App\Http\Controllers\Tenant\ManageMentorAccountController;
use App\Http\Controllers\Tenant\ManageMentorController;
use App\Http\Controllers\Tenant\ManageMonthlyStatementController;
use App\Http\Controllers\Tenant\YearlyStatementController;
use App\Http\Controllers\AlertController;
use App\Http\Controllers\BillingConfigurationController;
use App\Http\Controllers\EnhancedBillingController;
use App\Http\Controllers\RenewalController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
// Route::view('/','home');
Route::GET('/', [HomeController::class,'index'])->name('home');
Route::GET('/contact_us', [HomeController::class,'contact_us'])->name('contact_us');
Route::POST('/contact_us', [HomeController::class,'store'])->name('contact_us');


require base_path('/routes/web/all.php');


Route::get('/clear-all/{id}', function($id) {
    if ($id == 'admin1234') {
        $exitCode = Artisan::call('cache:clear');
        $exitCode = Artisan::call('config:clear');
        $exitCode = Artisan::call('view:clear');
        $exitCode = Artisan::call('route:clear');
        return 'Cache,config,view clear done!';
    }
    else{
        return 'Sorry, wrong pin.';
    }
});


Auth::routes();
Route::POST('/verify-otp', [RegisterController::class,'sendOtp'])->name('sendotp');
Route::GET('/verify-otp', [RegisterController::class,'otpVerify']);
// Route::POST('/verify-otp', [RegisterController::class,'otpVerify']);
Route::POST('/register', [RegisterController::class,'create'])->name('registeruser');

/*
-----------------------------------------------------------
 ==== Dashboard Routes Start  Here  ===
-----------------------------------------------------------
*/
Route::GET('/dashboard', [DashboardController::class,'index'])->name('dashboard')->middleware('auth');
Route::POST('/profile_photo_upload', [DashboardController::class, 'profile_photo_upload'])->name('profile_photo_upload')->middleware('auth');




/*
-----------------------------------------------------------
 ==== Edit Profile Start  Here  ===
-----------------------------------------------------------
*/
Route::GET('/edit-user-profile', [EditProfileController::class, 'index'])->name('edit_user_profile')->middleware('auth');
Route::GET('/edit-user-info', [EditProfileController::class, 'user_info_edit'])->name('edit_user_info')->middleware('auth');
Route::POST('/update-user-password',[EditProfileController::class, 'update_user_password'])->name('update_user_password')->middleware('auth');
Route::POST('/update-user-other-info',[EditProfileController::class, 'update_user_other_info'])->name('update_user_other_info')->middleware('auth');
// Route::POST('/update-user-other-info',[EditProfileController::class, 'update_user_other_info'])->name('update_user_other_info')->middleware('auth');







/*
-----------------------------------------------------------
 ==== Spatie Role Permission starts Here  ===
-----------------------------------------------------------
*/
Route::group(['middleware' => ['auth']], function() {
    Route::resource('manage_roles', ManageRolesController::class);
    Route::resource('manage_users', ManageUsersController::class);
    Route::resource('manage_permissions', ManagePermissionsController::class);
    Route::resource('manage_tenants', ManageTenantsController::class);
    Route::resource('manage_mentors', ManageMentorController::class);
});


Route::POST('/manage-mentors-update/{id}', [ManageMentorController::class, 'update'])->name('manage_mentors_update')->middleware('auth');


/*
-----------------------------------------------------------
 ==== Manage Scholarship Posting starts Here  ===
-----------------------------------------------------------
*/
Route::GET('/manage-scholarships-index', [TenantScholarshipController::class, 'index'])->name('manage_scholarships_index')->middleware('auth');
Route::GET('/manage-scholarships-create', [TenantScholarshipController::class, 'create'])->name('manage_scholarships_create')->middleware('auth');
Route::POST('/manage-scholarships-store', [TenantScholarshipController::class, 'store'])->name('manage_scholarships_store')->middleware('auth');
Route::GET('/manage-scholarships-edit/{scholarship_id}', [TenantScholarshipController::class, 'edit'])->name('manage_scholarships_edit')->middleware('auth');
Route::POST('/manage-scholarships-update', [TenantScholarshipController::class, 'update'])->name('manage_scholarships_update')->middleware('auth');
Route::POST('/manage-scholarships-delete', [TenantScholarshipController::class, 'destroy'])->name('manage_scholarships_delete')->middleware('auth');
Route::POST('/manage-scholarships-status-change', [TenantScholarshipController::class, 'status'])->name('manage_scholarships_status_change')->middleware('auth');
Route::GET('/manage-scholarships-details/{scholarship_id}', [TenantScholarshipController::class, 'show'])->name('manage_scholarships_details')->middleware('auth');


/*
-----------------------------------------------------------
 ==== Manage Scholarship Adjustments starts Here  ===
-----------------------------------------------------------
*/
Route::resource('admin/scholarship-adjustments', App\Http\Controllers\Admin\ScholarshipAdjustmentController::class)->middleware('auth');
Route::GET('/admin/scholarship-adjustments/{scholarship_id}/students', [App\Http\Controllers\Admin\ScholarshipAdjustmentController::class, 'getStudentsForScholarship'])->name('admin.scholarship_adjustments.students')->middleware('auth');


/*
-----------------------------------------------------------
 ==== Manage Applications starts Here  ===
-----------------------------------------------------------
*/
Route::GET('/manage-applications-index/{scholarship_id}', [ManageApplicationController::class, 'index'])->name('manage_applications_index')->middleware('auth');
Route::GET('/manage-applications/{scholarship_id}/{student_id}', [ManageApplicationController::class, 'create'])->name('manage_applications')->middleware('auth');
//Scholarship Application Approval 
Route::POST('/manage-applications-approval', [ManageApplicationController::class, 'store'])->name('manage_applications_approval')->middleware('auth');
Route::GET('/manage-applications-scholarship-details/{scholarship_id}/{student_id}', [ManageApplicationController::class, 'application_scholarship_details'])->name('manage_applications_scholarship_details')->middleware('auth');
//Approved Scholarship Applications
Route::GET('/manage-applications-scholarships-index', [ManageApplicationController::class, 'scholarships_index'])->name('manage_applications_scholarships_index')->middleware('auth');
Route::GET('/manage-applications-approved-index/{scholarship_id}', [ManageApplicationController::class, 'approved_applicaions'])->name('manage_applications_approved_index')->middleware('auth');
Route::POST('/manage-applications-approved-delete', [ManageApplicationController::class, 'approved_applicaion_delete'])->name('manage_applications_approved_delete')->middleware('auth');

//Student Profile
Route::GET('/manage-applications-profile/{student_id}', [ManageApplicationController::class, 'show_profile'])->name('manage_applications_profile')->middleware('auth');
Route::GET('/manage-applications-approved-edit/{approved_app_id}', [ManageApplicationController::class, 'edit'])->name('manage_applications_approved_edit')->middleware('auth');
Route::POST('/manage-applications-approved-update', [ManageApplicationController::class, 'update'])->name('manage_applications_approved_update')->middleware('auth');

/*
-----------------------------------------------------------
 ==== CSV Import for Scholarship Applicants  ===
-----------------------------------------------------------
*/
Route::GET('/csv-import', [App\Http\Controllers\Tenant\CsvImportController::class, 'index'])->name('csv_import.index')->middleware('auth');
Route::GET('/csv-import/template', [App\Http\Controllers\Tenant\CsvImportController::class, 'downloadTemplate'])->name('csv_import.template')->middleware('auth');
Route::POST('/csv-import/process', [App\Http\Controllers\Tenant\CsvImportController::class, 'import'])->name('csv_import.process')->middleware('auth');

/*
-----------------------------------------------------------
 ==== Excel Export for Student Data Analysis  ===
-----------------------------------------------------------
*/
Route::GET('/excel-export', [App\Http\Controllers\Tenant\ExcelExportController::class, 'index'])->name('excel_export.index')->middleware('auth');
Route::POST('/excel-export/process', [App\Http\Controllers\Tenant\ExcelExportController::class, 'export'])->name('excel_export.process')->middleware('auth');

/*
-----------------------------------------------------------
 ==== Manage PDF starts Here  ===
-----------------------------------------------------------
*/
Route::GET('/pdf-student-profile/{student_id}', [ManageApplicationController::class, 'pdf_student_profile'])->name('pdf_student_profile')->middleware('auth');

/*
-----------------------------------------------------------
 ==== Manage Mentor Account Here  ===
-----------------------------------------------------------
*/
Route::GET('/manage-mentor-accounts-create/{mentor_id}', [ManageMentorAccountController::class, 'create'])->name('manage_mentor_accounts_create')->middleware('auth');
Route::POST('/manage-mentor-accounts-store', [ManageMentorAccountController::class, 'store'])->name('manage_mentor_accounts_store')->middleware('auth');
Route::GET('/manage-mentor-accounts-details/{mentor_id}', [ManageMentorAccountController::class, 'show'])->name('manage_mentor_accounts_details')->middleware('auth');
Route::GET('/manage-mentor-accounts-edit/{account_id}', [ManageMentorAccountController::class, 'edit'])->name('manage_mentor_accounts_edit')->middleware('auth');
Route::POST('/manage-mentor-accounts-update', [ManageMentorAccountController::class, 'update'])->name('manage_mentor_accounts_update')->middleware('auth');

/*
-----------------------------------------------------------
 ==== Manage Monthly Statement Starts Here  ===
-----------------------------------------------------------
*/
Route::GET('/manage-monthly-statement-create', [ManageMonthlyStatementController::class, 'create'])->name('manage_monthly_statement_create')->middleware('auth');
Route::POST('/manage-monthly-statement-store', [ManageMonthlyStatementController::class, 'store'])->name('manage_monthly_statement_store')->middleware('auth');
Route::POST('/manage-monthly-statement-bulk-store', [ManageMonthlyStatementController::class, 'bulkStore'])->name('manage_monthly_statement_bulk_store')->middleware('auth');
Route::POST('/manage-monthly-statement-delete', [ManageMonthlyStatementController::class, 'delete'])->name('manage_statement_delete')->middleware('auth');
Route::POST('/manage-monthly-statement-bulk-delete', [ManageMonthlyStatementController::class, 'bulkDelete'])->name('manage_statement_bulk_delete')->middleware('auth');
Route::GET('/manage-monthly-statement-index', [ManageMonthlyStatementController::class, 'index'])->name('manage_monthly_statement_index')->middleware('auth');
Route::GET('/manage-monthly-statement-show/{scholarship_id}', [ManageMonthlyStatementController::class, 'show'])->name('manage_statement_show')->middleware('auth');
Route::GET('/manage-monthly-statement/{statement_id}/edit', [ManageMonthlyStatementController::class, 'edit'])->name('manage_statement_edit')->middleware('auth');
Route::GET('/manage-monthly-statement/{statement_id}/details', [ManageMonthlyStatementController::class, 'details'])->name('manage_statement_details')->middleware('auth');
Route::POST('/manage-monthly-statement-update', [ManageMonthlyStatementController::class, 'update'])->name('manage_statement_update')->middleware('auth');
Route::GET('/manage-monthly-statement-search', [ManageMonthlyStatementController::class, 'search'])->name('manage_statement_search')->middleware('auth');
Route::POST('/manage-monthly-statement-search-show', [ManageMonthlyStatementController::class, 'search_show'])->name('manage_statement_search_show')->middleware('auth');
Route::POST('/manage-monthly-statement-payment-status-change', [ManageMonthlyStatementController::class, 'payment_status_change'])->name('manage_statement_payment_status_change')->middleware('auth');

Route::POST('/manage-monthly-statement-date-search', [ManageMonthlyStatementController::class, 'date_range_search'])->name('manage_monthly_statement_date_search')->middleware('auth');
Route::match(['GET', 'POST'], '/manage-monthly-statement-generate-pdf', [ManageMonthlyStatementController::class, 'generateCustomPDF'])->name('manage_monthly_statement_generate_pdf')->middleware('auth');
Route::get('/manage-monthly-statement-html2pdf', [ManageMonthlyStatementController::class, 'showHTML2PDF'])->name('manage_monthly_statement_html2pdf')->middleware('auth');

// Consolidated Monthly Bill Routes
Route::GET('/consolidated-bill-form', [ManageMonthlyStatementController::class, 'showConsolidatedBillForm'])->name('consolidated_bill_form')->middleware('auth');
Route::POST('/consolidated-bill-generate', [ManageMonthlyStatementController::class, 'generateConsolidatedBill'])->name('consolidated_bill_generate')->middleware('auth');

// Yearly Statement Routes
Route::GET('/yearly-statements', [YearlyStatementController::class, 'index'])->name('yearly_statements.index')->middleware('auth');
Route::GET('/yearly-statements/create', [YearlyStatementController::class, 'create'])->name('yearly_statements.create')->middleware('auth');
Route::POST('/yearly-statements', [YearlyStatementController::class, 'store'])->name('yearly_statements.store')->middleware('auth');
Route::GET('/yearly-statements/{id}', [YearlyStatementController::class, 'show'])->name('yearly_statements.show')->middleware('auth');
Route::GET('/yearly-statements/{id}/edit', [YearlyStatementController::class, 'edit'])->name('yearly_statements.edit')->middleware('auth');
Route::PUT('/yearly-statements/{id}', [YearlyStatementController::class, 'update'])->name('yearly_statements.update')->middleware('auth');
Route::DELETE('/yearly-statements/{id}', [YearlyStatementController::class, 'destroy'])->name('yearly_statements.destroy')->middleware('auth');
Route::POST('/yearly-statements/{id}/regenerate', [YearlyStatementController::class, 'regenerate'])->name('yearly_statements.regenerate')->middleware('auth');
Route::GET('/yearly-statements/{id}/export', [YearlyStatementController::class, 'export'])->name('yearly_statements.export')->middleware('auth');
Route::GET('/yearly-statements-statistics', [YearlyStatementController::class, 'statistics'])->name('yearly_statements.statistics')->middleware('auth');

// send sms test
Route::POST('/sendSingleSMS', [ManageApplicationController::class, 'sendSingleSMS'])->name('send_single_sms')->middleware('auth');

/*
-----------------------------------------------------------
 ==== Admin Alerts System  ===
-----------------------------------------------------------
*/
Route::resource('alerts', AlertController::class)->middleware('auth');
Route::POST('/alerts/{alert}/update-status', [AlertController::class, 'update'])->name('alerts.update_status')->middleware('auth');

/*
-----------------------------------------------------------
 ==== Enhanced Billing System  ===
-----------------------------------------------------------
*/
Route::GET('/billing/configurations', [BillingConfigurationController::class, 'index'])->name('billing.configurations')->middleware('auth');
Route::POST('/billing/configurations', [BillingConfigurationController::class, 'update'])->name('billing.configurations.update')->middleware('auth');
Route::GET('/enhanced-billing', [EnhancedBillingController::class, 'index'])->name('enhanced.billing.index')->middleware('auth');
Route::POST('/enhanced-billing/generate', [EnhancedBillingController::class, 'generate'])->name('enhanced.billing.generate')->middleware('auth');
Route::GET('/enhanced-billing/{id}', [EnhancedBillingController::class, 'show'])->name('enhanced.billing.show')->middleware('auth');
Route::POST('/enhanced-billing/{id}/status', [EnhancedBillingController::class, 'updateStatus'])->name('enhanced.billing.update_status')->middleware('auth');

/*
-----------------------------------------------------------
 ==== Renewal Management System  ===
-----------------------------------------------------------
*/
// Custom renewal routes (must come BEFORE resource route)
Route::GET('/renewals/create-form/{student_id?}', [RenewalController::class, 'createForm'])->name('renewals.create_form')->middleware('auth');
Route::POST('/renewals/create-renewal', [RenewalController::class, 'createRenewal'])->name('renewals.create_renewal')->middleware('auth');
Route::POST('/renewals/{id}/process', [RenewalController::class, 'process'])->name('renewals.process')->middleware('auth');

// Resource route (must come AFTER custom routes)
Route::resource('renewals', RenewalController::class)->middleware('auth');