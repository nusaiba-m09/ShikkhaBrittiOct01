<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class GenerateActiveRecipientsReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'report:active-recipients';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate Excel report of all active scholarship recipients with primary keys and phone numbers';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Fetching active scholarship recipients...');

        // Get all active scholarship recipients
        $recipients = DB::table('students as s')
            ->join('approved_applications as aa', 's.id', '=', 'aa.student_id')
            ->join('scholarships as sch', 'aa.scholarship_id', '=', 'sch.id')
            ->leftJoin('accounts as a', 'aa.account_id', '=', 'a.id')
            ->leftJoin('monthly_statements as ms', function($join) {
                $join->on('s.id', '=', 'ms.student_id')
                     ->on('aa.scholarship_id', '=', 'ms.scholarship_id');
            })
            ->select([
                's.id AS student_id',
                's.sid AS student_sid',
                's.name AS student_name',
                's.phone AS student_phone',
                's.email AS student_email',
                's.father_name',
                's.mother_name',
                's.father_profession',
                's.mother_profession',
                's.dob AS date_of_birth',
                's.gender',
                's.aim_in_life',
                's.family_income',
                's.income_source',
                's.reference_name',
                's.reference_phone',
                's.status AS student_status',
                'aa.id AS application_id',
                'aa.approved_amount',
                'aa.approval_date',
                'aa.from_date',
                'aa.to_date',
                'sch.id AS scholarship_id',
                'sch.scholarship_title',
                'sch.level AS scholarship_level',
                'sch.deadline AS scholarship_deadline',
                'sch.status AS scholarship_status',
                'a.id AS account_id',
                'a.account_type',
                'a.account_title',
                'ms.id AS monthly_statement_id',
                'ms.month_year',
                'ms.charges',
                'ms.grand_total',
                'ms.status AS statement_status'
            ])
            ->where('s.status', 'ACTIVE')
            ->where('sch.status', 'ACTIVE')
            ->where(function($query) {
                $query->whereNull('sch.deadline')
                      ->orWhere('sch.deadline', '>=', now());
            })
            ->orderBy('s.name')
            ->orderBy('sch.scholarship_title')
            ->get();

        if ($recipients->isEmpty()) {
            $this->error('No active recipients found!');
            return 1;
        }

        $this->info("Found {$recipients->count()} active recipients. Creating Excel report...");

        // Create new Spreadsheet
        $spreadsheet = new Spreadsheet();
        
        // Set document properties
        $spreadsheet->getProperties()
            ->setCreator('Shikkha Britti System')
            ->setLastModifiedBy('Shikkha Britti System')
            ->setTitle('Active Scholarship Recipients Report')
            ->setSubject('Active Scholarship Recipients with Primary Keys and Phone Numbers')
            ->setDescription('Comprehensive report of all active scholarship recipients');

        // Main data sheet
        $mainSheet = $spreadsheet->getActiveSheet();
        $mainSheet->setTitle('Active Recipients');

        // Set headers
        $headers = [
            'Student ID (PK)',
            'Student SID',
            'Student Name',
            'Phone Number',
            'Email',
            'Father Name',
            'Mother Name',
            'Father Profession',
            'Mother Profession',
            'Date of Birth',
            'Gender',
            'Aim in Life',
            'Family Income',
            'Income Source',
            'Reference Name',
            'Reference Phone',
            'Student Status',
            'Application ID (PK)',
            'Approved Amount',
            'Approval Date',
            'From Date',
            'To Date',
            'Scholarship ID (PK)',
            'Scholarship Title',
            'Scholarship Level',
            'Scholarship Deadline',
            'Scholarship Status',
            'Account ID (PK)',
            'Account Type',
            'Account Title',
            'Monthly Statement ID (PK)',
            'Month Year',
            'Charges',
            'Grand Total',
            'Statement Status'
        ];

        $mainSheet->fromArray($headers, null, 'A1');

        // Style headers
        $headerStyle = [
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4472C4'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ];

        $mainSheet->getStyle('A1:AG1')->applyFromArray($headerStyle);

        // Add data
        $row = 2;
        foreach ($recipients as $recipient) {
            $mainSheet->setCellValue('A' . $row, $recipient->student_id);
            $mainSheet->setCellValue('B' . $row, $recipient->student_sid);
            $mainSheet->setCellValue('C' . $row, $recipient->student_name);
            $mainSheet->setCellValue('D' . $row, $recipient->student_phone);
            $mainSheet->setCellValue('E' . $row, $recipient->student_email);
            $mainSheet->setCellValue('F' . $row, $recipient->father_name);
            $mainSheet->setCellValue('G' . $row, $recipient->mother_name);
            $mainSheet->setCellValue('H' . $row, $recipient->father_profession);
            $mainSheet->setCellValue('I' . $row, $recipient->mother_profession);
            $mainSheet->setCellValue('J' . $row, $recipient->date_of_birth);
            $mainSheet->setCellValue('K' . $row, $recipient->gender);
            $mainSheet->setCellValue('L' . $row, $recipient->aim_in_life);
            $mainSheet->setCellValue('M' . $row, $recipient->family_income);
            $mainSheet->setCellValue('N' . $row, $recipient->income_source);
            $mainSheet->setCellValue('O' . $row, $recipient->reference_name);
            $mainSheet->setCellValue('P' . $row, $recipient->reference_phone);
            $mainSheet->setCellValue('Q' . $row, $recipient->student_status);
            $mainSheet->setCellValue('R' . $row, $recipient->application_id);
            $mainSheet->setCellValue('S' . $row, $recipient->approved_amount);
            $mainSheet->setCellValue('T' . $row, $recipient->approval_date);
            $mainSheet->setCellValue('U' . $row, $recipient->from_date);
            $mainSheet->setCellValue('V' . $row, $recipient->to_date);
            $mainSheet->setCellValue('W' . $row, $recipient->scholarship_id);
            $mainSheet->setCellValue('X' . $row, $recipient->scholarship_title);
            $mainSheet->setCellValue('Y' . $row, $recipient->scholarship_level);
            $mainSheet->setCellValue('Z' . $row, $recipient->scholarship_deadline);
            $mainSheet->setCellValue('AA' . $row, $recipient->scholarship_status);
            $mainSheet->setCellValue('AB' . $row, $recipient->account_id);
            $mainSheet->setCellValue('AC' . $row, $recipient->account_type);
            $mainSheet->setCellValue('AD' . $row, $recipient->account_title);
            $mainSheet->setCellValue('AE' . $row, $recipient->monthly_statement_id);
            $mainSheet->setCellValue('AF' . $row, $recipient->month_year);
            $mainSheet->setCellValue('AG' . $row, $recipient->charges);
            $mainSheet->setCellValue('AH' . $row, $recipient->grand_total);
            $mainSheet->setCellValue('AI' . $row, $recipient->statement_status);
            $row++;
        }

        // Auto-size columns
        foreach (range('A', 'AI') as $col) {
            $mainSheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Add borders to data
        $dataStyle = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ];
        $mainSheet->getStyle('A1:AI' . ($row - 1))->applyFromArray($dataStyle);

        // Create Summary sheet
        $summarySheet = $spreadsheet->createSheet();
        $summarySheet->setTitle('Summary');

        // Summary data
        $summaryData = [
            ['Metric', 'Value'],
            ['Total Active Recipients', $recipients->count()],
            ['Total Scholarships', $recipients->groupBy('scholarship_id')->count()],
            ['Total Approved Amount', 'BDT ' . number_format($recipients->sum('approved_amount'), 2)],
            ['Recipients by Level', ''],
        ];

        // Add level breakdown
        $levelBreakdown = $recipients->groupBy('level');
        foreach ($levelBreakdown as $level => $levelRecipients) {
            $summaryData[] = ["  - {$level}", $levelRecipients->count()];
        }

        $summaryData[] = ['Recipients by Account Type', ''];
        $accountBreakdown = $recipients->groupBy('account_type');
        foreach ($accountBreakdown as $accountType => $accountRecipients) {
            $summaryData[] = ["  - {$accountType}", $accountRecipients->count()];
        }

        $summarySheet->fromArray($summaryData, null, 'A1');

        // Style summary sheet
        $summarySheet->getStyle('A1:B1')->applyFromArray($headerStyle);
        $summarySheet->getColumnDimension('A')->setAutoSize(true);
        $summarySheet->getColumnDimension('B')->setAutoSize(true);

        // Create Scholarship Breakdown sheet
        $scholarshipSheet = $spreadsheet->createSheet();
        $scholarshipSheet->setTitle('Scholarship Breakdown');

        $scholarshipData = [
            ['Scholarship Title', 'Recipient Count', 'Total Amount', 'Average Amount']
        ];

        $scholarshipBreakdown = $recipients->groupBy('scholarship_title');
        foreach ($scholarshipBreakdown as $title => $scholarshipRecipients) {
            $scholarshipData[] = [
                $title,
                $scholarshipRecipients->count(),
                'BDT ' . number_format($scholarshipRecipients->sum('approved_amount'), 2),
                'BDT ' . number_format($scholarshipRecipients->avg('approved_amount'), 2)
            ];
        }

        $scholarshipSheet->fromArray($scholarshipData, null, 'A1');
        $scholarshipSheet->getStyle('A1:D1')->applyFromArray($headerStyle);
        foreach (range('A', 'D') as $col) {
            $scholarshipSheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Save the file
        $filename = 'active_scholarship_recipients_' . now()->format('Y-m-d_H-i-s') . '.xlsx';
        $writer = new Xlsx($spreadsheet);
        $writer->save($filename);

        $this->info("Excel report created successfully: {$filename}");
        $this->info("Total active recipients: {$recipients->count()}");
        
        // Show sample data
        $this->info("\nSample data (first 5 recipients):");
        foreach ($recipients->take(5) as $i => $recipient) {
            $this->line(($i + 1) . ". {$recipient->student_name} (ID: {$recipient->student_id}) - {$recipient->student_phone} - {$recipient->scholarship_title}");
        }

        return 0;
    }
}
