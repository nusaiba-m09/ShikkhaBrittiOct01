<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\Address;
use App\Models\ApprovedApplication;
use App\Models\Degree;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Font;

class ExcelExportController extends Controller
{
    /**
     * Show the export form
     */
    public function index()
    {
        $totalStudents = Student::count();
        $studentsWithApplications = Student::whereHas('scholarships')->count();
        $studentsWithAccounts = Student::whereHas('student_accounts')->count();
        $studentsWithAddresses = Student::whereHas('address')->count();
        
        return view('tenant.excel_export.index', [
            'totalStudents' => $totalStudents,
            'studentsWithApplications' => $studentsWithApplications,
            'studentsWithAccounts' => $studentsWithAccounts,
            'studentsWithAddresses' => $studentsWithAddresses,
        ]);
    }

    /**
     * Export students data to Excel
     */
    public function export(Request $request)
    {
        $request->validate([
            'export_type' => 'required|in:all,with_applications,with_accounts,with_addresses',
            'include_relationships' => 'array',
        ]);

        $exportType = $request->export_type;
        $includeRelationships = $request->include_relationships ?? [];

        // Get students based on export type
        $students = $this->getStudentsByType($exportType);
        
        // Create Excel file
        $spreadsheet = new Spreadsheet();
        
        // Create multiple sheets for different data types
        $this->createStudentSheet($spreadsheet, $students);
        
        if (in_array('applications', $includeRelationships)) {
            $this->createApplicationsSheet($spreadsheet, $students);
        }
        
        if (in_array('addresses', $includeRelationships)) {
            $this->createAddressesSheet($spreadsheet, $students);
        }
        
        if (in_array('accounts', $includeRelationships)) {
            $this->createAccountsSheet($spreadsheet, $students);
        }
        
        if (in_array('degrees', $includeRelationships)) {
            $this->createDegreesSheet($spreadsheet, $students);
        }

        // Set the first sheet as active
        $spreadsheet->setActiveSheetIndex(0);

        // Create the Excel file
        $writer = new Xlsx($spreadsheet);
        
        $filename = 'students_export_' . date('Y-m-d_H-i-s') . '.xlsx';
        $filepath = storage_path('app/public/exports/' . $filename);
        
        // Ensure directory exists
        if (!file_exists(dirname($filepath))) {
            mkdir(dirname($filepath), 0755, true);
        }
        
        $writer->save($filepath);

        return response()->download($filepath, $filename)->deleteFileAfterSend();
    }

    /**
     * Get students based on export type
     */
    private function getStudentsByType($exportType)
    {
        $query = Student::with([
            'user',
            'address',
            'student_accounts',
            'degree_information',
            'scholarships',
            'monthly_statements'
        ]);

        switch ($exportType) {
            case 'with_applications':
                $query->whereHas('scholarships');
                break;
            case 'with_accounts':
                $query->whereHas('student_accounts');
                break;
            case 'with_addresses':
                $query->whereHas('address');
                break;
            case 'all':
            default:
                // Get all students
                break;
        }

        return $query->get();
    }

    /**
     * Create main students sheet
     */
    private function createStudentSheet($spreadsheet, $students)
    {
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Students');

        // Headers
        $headers = [
            'Student ID',
            'Student Name',
            'Email',
            'Phone',
            'Date of Birth',
            'Gender',
            'Father Name',
            'Father Profession',
            'Mother Name',
            'Mother Profession',
            'Siblings',
            'Aim in Life',
            'Reference Name',
            'Reference Profession',
            'Reference Phone',
            'Family Income',
            'Income Source',
            'Other Scholarship',
            'Reason for Scholarship',
            'Has User Account',
            'Has Addresses',
            'Has Bank Account',
            'Has Degree Info',
            'Has Applications',
            'Created Date',
            'Updated Date'
        ];

        $this->setHeaders($sheet, $headers);

        // Data rows
        $row = 2;
        foreach ($students as $student) {
            $sheet->setCellValue('A' . $row, $student->sid);
            $sheet->setCellValue('B' . $row, $student->name);
            $sheet->setCellValue('C' . $row, $student->email);
            $sheet->setCellValue('D' . $row, $student->phone);
            $sheet->setCellValue('E' . $row, $student->dob ? date('Y-m-d', strtotime($student->dob)) : '');
            $sheet->setCellValue('F' . $row, $student->gender);
            $sheet->setCellValue('G' . $row, $student->father_name);
            $sheet->setCellValue('H' . $row, $student->father_profession);
            $sheet->setCellValue('I' . $row, $student->mother_name);
            $sheet->setCellValue('J' . $row, $student->mother_profession);
            $sheet->setCellValue('K' . $row, $student->siblings);
            $sheet->setCellValue('L' . $row, $student->aim_in_life);
            $sheet->setCellValue('M' . $row, $student->reference_name);
            $sheet->setCellValue('N' . $row, $student->reference_profession);
            $sheet->setCellValue('O' . $row, $student->reference_phone);
            $sheet->setCellValue('P' . $row, $student->family_income);
            $sheet->setCellValue('Q' . $row, $student->income_source);
            $sheet->setCellValue('R' . $row, $student->other_scholarship);
            $sheet->setCellValue('S' . $row, $student->reason);
            $sheet->setCellValue('T' . $row, $student->user ? 'Yes' : 'No');
            $sheet->setCellValue('U' . $row, $student->address->count() > 0 ? 'Yes' : 'No');
            $sheet->setCellValue('V' . $row, $student->student_accounts->count() > 0 ? 'Yes' : 'No');
            $sheet->setCellValue('W' . $row, $student->degree_information ? 'Yes' : 'No');
            $sheet->setCellValue('X' . $row, $student->scholarships->count() > 0 ? 'Yes' : 'No');
            $sheet->setCellValue('Y' . $row, $student->created_at ? date('Y-m-d H:i:s', strtotime($student->created_at)) : '');
            $sheet->setCellValue('Z' . $row, $student->updated_at ? date('Y-m-d H:i:s', strtotime($student->updated_at)) : '');
            
            $row++;
        }

        $this->autoSizeColumns($sheet, count($headers));
        $this->addDataValidation($sheet, $row - 1);
    }

    /**
     * Create applications sheet
     */
    private function createApplicationsSheet($spreadsheet, $students)
    {
        $sheet = $spreadsheet->createSheet();
        $sheet->setTitle('Applications');

        $headers = [
            'Student ID',
            'Student Name',
            'Scholarship ID',
            'Scholarship Title',
            'Approved Amount',
            'Approval Cost',
            'From Date',
            'To Date',
            'Approval Date',
            'Approved By',
            'Account ID',
            'Application Status'
        ];

        $this->setHeaders($sheet, $headers);

        $row = 2;
        foreach ($students as $student) {
            foreach ($student->scholarships as $scholarship) {
                $approvedApp = ApprovedApplication::where('student_id', $student->id)
                    ->where('scholarship_id', $scholarship->id)
                    ->first();

                $sheet->setCellValue('A' . $row, $student->sid);
                $sheet->setCellValue('B' . $row, $student->name);
                $sheet->setCellValue('C' . $row, $scholarship->id);
                $sheet->setCellValue('D' . $row, $scholarship->scholarship_title);
                
                if ($approvedApp) {
                    $sheet->setCellValue('E' . $row, $approvedApp->approved_amount);
                    $sheet->setCellValue('F' . $row, $approvedApp->approved_cost);
                    $sheet->setCellValue('G' . $row, $approvedApp->from_date ? date('Y-m-d', strtotime($approvedApp->from_date)) : '');
                    $sheet->setCellValue('H' . $row, $approvedApp->to_date ? date('Y-m-d', strtotime($approvedApp->to_date)) : '');
                    $sheet->setCellValue('I' . $row, $approvedApp->approval_date ? date('Y-m-d H:i:s', strtotime($approvedApp->approval_date)) : '');
                    $sheet->setCellValue('J' . $row, $approvedApp->approved_by);
                    $sheet->setCellValue('K' . $row, $approvedApp->account_id);
                    $sheet->setCellValue('L' . $row, 'Approved');
                } else {
                    $sheet->setCellValue('L' . $row, 'Pending');
                }
                
                $row++;
            }
        }

        $this->autoSizeColumns($sheet, count($headers));
        $this->addDataValidation($sheet, $row - 1);
    }

    /**
     * Create addresses sheet
     */
    private function createAddressesSheet($spreadsheet, $students)
    {
        $sheet = $spreadsheet->createSheet();
        $sheet->setTitle('Addresses');

        $headers = [
            'Student ID',
            'Student Name',
            'Address Type',
            'Division',
            'District',
            'Upazila',
            'Area',
            'Same as Present',
            'Status',
            'Created Date'
        ];

        $this->setHeaders($sheet, $headers);

        $row = 2;
        foreach ($students as $student) {
            foreach ($student->address as $address) {
                $sheet->setCellValue('A' . $row, $student->sid);
                $sheet->setCellValue('B' . $row, $student->name);
                $sheet->setCellValue('C' . $row, $address->address_type);
                $sheet->setCellValue('D' . $row, $address->division);
                $sheet->setCellValue('E' . $row, $address->district);
                $sheet->setCellValue('F' . $row, $address->upazila);
                $sheet->setCellValue('G' . $row, $address->area);
                $sheet->setCellValue('H' . $row, $address->same_as_present ? 'Yes' : 'No');
                $sheet->setCellValue('I' . $row, $address->status);
                $sheet->setCellValue('J' . $row, $address->created_at ? date('Y-m-d H:i:s', strtotime($address->created_at)) : '');
                
                $row++;
            }
        }

        $this->autoSizeColumns($sheet, count($headers));
        $this->addDataValidation($sheet, $row - 1);
    }

    /**
     * Create accounts sheet
     */
    private function createAccountsSheet($spreadsheet, $students)
    {
        $sheet = $spreadsheet->createSheet();
        $sheet->setTitle('Accounts');

        $headers = [
            'Student ID',
            'Student Name',
            'Account Title',
            'Account Type',
            'Account Number',
            'Bank Name',
            'Branch Name',
            'Account Status',
            'Notes',
            'Created Date'
        ];

        $this->setHeaders($sheet, $headers);

        $row = 2;
        foreach ($students as $student) {
            foreach ($student->student_accounts as $account) {
                $sheet->setCellValue('A' . $row, $student->sid);
                $sheet->setCellValue('B' . $row, $student->name);
                $sheet->setCellValue('C' . $row, $account->account_title);
                $sheet->setCellValue('D' . $row, $account->account_type);
                $sheet->setCellValue('E' . $row, $account->account_number);
                $sheet->setCellValue('F' . $row, $account->bank_name);
                $sheet->setCellValue('G' . $row, $account->branch_name);
                $sheet->setCellValue('H' . $row, $account->account_status);
                $sheet->setCellValue('I' . $row, $account->note);
                $sheet->setCellValue('J' . $row, $account->created_at ? date('Y-m-d H:i:s', strtotime($account->created_at)) : '');
                
                $row++;
            }
        }

        $this->autoSizeColumns($sheet, count($headers));
        $this->addDataValidation($sheet, $row - 1);
    }

    /**
     * Create degrees sheet
     */
    private function createDegreesSheet($spreadsheet, $students)
    {
        $sheet = $spreadsheet->createSheet();
        $sheet->setTitle('Degrees');

        $headers = [
            'Student ID',
            'Student Name',
            'Degree Title',
            'Institution',
            'Department',
            'Session',
            'Current Semester',
            'CGPA',
            'Created Date'
        ];

        $this->setHeaders($sheet, $headers);

        $row = 2;
        foreach ($students as $student) {
            if ($student->degree_information) {
                $degree = $student->degree_information;
                
                $sheet->setCellValue('A' . $row, $student->sid);
                $sheet->setCellValue('B' . $row, $student->name);
                $sheet->setCellValue('C' . $row, $degree->degree_title);
                $sheet->setCellValue('D' . $row, $degree->institution);
                $sheet->setCellValue('E' . $row, $degree->department);
                $sheet->setCellValue('F' . $row, $degree->session);
                $sheet->setCellValue('G' . $row, $degree->current_semester);
                $sheet->setCellValue('H' . $row, $degree->cgpa);
                $sheet->setCellValue('I' . $row, $degree->created_at ? date('Y-m-d H:i:s', strtotime($degree->created_at)) : '');
                
                $row++;
            }
        }

        $this->autoSizeColumns($sheet, count($headers));
        $this->addDataValidation($sheet, $row - 1);
    }

    /**
     * Set headers with styling
     */
    private function setHeaders($sheet, $headers)
    {
        $column = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($column . '1', $header);
            $sheet->getStyle($column . '1')->applyFromArray([
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                    'size' => 12,
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4472C4'],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => '000000'],
                    ],
                ],
            ]);
            $column++;
        }
    }

    /**
     * Auto-size columns
     */
    private function autoSizeColumns($sheet, $columnCount)
    {
        for ($i = 0; $i < $columnCount; $i++) {
            $sheet->getColumnDimensionByColumn($i + 1)->setAutoSize(true);
        }
    }

    /**
     * Add data validation and formatting
     */
    private function addDataValidation($sheet, $lastRow)
    {
        if ($lastRow > 1) {
            // Add borders to data rows
            $sheet->getStyle('A1:' . $sheet->getHighestColumn() . $lastRow)->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => 'CCCCCC'],
                    ],
                ],
            ]);

            // Add alternating row colors
            for ($row = 2; $row <= $lastRow; $row++) {
                if ($row % 2 == 0) {
                    $sheet->getStyle('A' . $row . ':' . $sheet->getHighestColumn() . $row)->applyFromArray([
                        'fill' => [
                            'fillType' => Fill::FILL_SOLID,
                            'startColor' => ['rgb' => 'F8F9FA'],
                        ],
                    ]);
                }
            }

            // Freeze first row
            $sheet->freezePane('A2');
        }
    }
}