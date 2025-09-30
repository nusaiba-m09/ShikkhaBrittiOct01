<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use Exception;

class ExcelImportService
{
    /**
     * Read Excel file and return data as array
     */
    public function readExcelFile($filePath)
    {
        try {
            if (!file_exists($filePath)) {
                throw new Exception("Excel file not found: {$filePath}");
            }

            $spreadsheet = IOFactory::load($filePath);
            $worksheet = $spreadsheet->getActiveSheet();
            
            // Get the highest row and column numbers
            $highestRow = $worksheet->getHighestRow();
            $highestColumn = $worksheet->getHighestColumn();
            $highestColumnIndex = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($highestColumn);
            
            // Get headers from first row
            $headers = [];
            for ($col = 1; $col <= $highestColumnIndex; $col++) {
                $cellValue = $worksheet->getCellByColumnAndRow($col, 1)->getValue();
                $headers[$col] = $cellValue;
            }
            
            // Read data rows
            $data = [];
            for ($row = 2; $row <= $highestRow; $row++) {
                $rowData = [];
                $hasData = false;
                
                for ($col = 1; $col <= $highestColumnIndex; $col++) {
                    $cellValue = $worksheet->getCellByColumnAndRow($col, $row)->getValue();
                    $rowData[$headers[$col]] = $this->cleanCellValue($cellValue);
                    
                    if (!empty($cellValue) && trim($cellValue) !== '') {
                        $hasData = true;
                    }
                }
                
                // Only add rows that have actual data
                if ($hasData) {
                    $data[] = $rowData;
                }
            }
            
            // Clean up the data - remove completely empty rows
            $cleanData = [];
            foreach ($data as $row) {
                $hasData = false;
                foreach ($row as $value) {
                    if (!empty($value) && trim($value) !== '') {
                        $hasData = true;
                        break;
                    }
                }
                if ($hasData) {
                    $cleanData[] = $row;
                }
            }
            
            // Additional check: ensure we have exactly the expected number of records
            if (count($cleanData) !== 100) {
                // If we don't have exactly 100 records, log a warning
                error_log("Expected 100 records but found " . count($cleanData) . " after cleaning");
            }
            
            // Debug: Check the last few rows
            $lastRows = array_slice($cleanData, -3);
            foreach ($lastRows as $index => $row) {
                $actualIndex = count($cleanData) - 3 + $index;
                $hasData = false;
                foreach ($row as $value) {
                    if (!empty($value) && trim($value) !== '') {
                        $hasData = true;
                        break;
                    }
                }
                if (!$hasData) {
                    error_log("Row " . ($actualIndex + 1) . " appears to be empty after cleaning");
                }
            }
            
            return [
                'headers' => array_values($headers),
                'data' => $cleanData,
                'total_rows' => count($cleanData),
                'total_columns' => count($headers)
            ];
            
        } catch (Exception $e) {
            throw new Exception("Error reading Excel file: " . $e->getMessage());
        }
    }
    
    /**
     * Clean cell value
     */
    private function cleanCellValue($value)
    {
        if (is_null($value)) {
            return null;
        }
        
        $value = trim($value);
        
        // Convert empty strings to null
        if ($value === '') {
            return null;
        }
        
        // Handle date values
        if (is_numeric($value) && $value > 1000) {
            // This might be an Excel date serial number
            try {
                $date = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value);
                return $date->format('Y-m-d');
            } catch (Exception $e) {
                // Not a date, return as is
            }
        }
        
        return $value;
    }
    
    /**
     * Validate Excel data structure
     */
    public function validateData($excelData)
    {
        $errors = [];
        $warnings = [];
        
        // Check required fields
        $requiredFields = [
            'Student Name', 'Student Phone', 'Father Name', 'Mother Name'
        ];
        
        foreach ($excelData['data'] as $rowIndex => $row) {
            $rowNumber = $rowIndex + 1; // +1 because we're now working with clean data
            
            // Skip completely empty rows or rows with only whitespace
            $hasData = false;
            foreach ($row as $value) {
                if (!empty($value) && trim($value) !== '') {
                    $hasData = true;
                    break;
                }
            }
            
            if (!$hasData) {
                continue;
            }
            
            foreach ($requiredFields as $field) {
                if (empty($row[$field]) || trim($row[$field]) === '') {
                    $warnings[] = "Row {$rowNumber}: Missing required field '{$field}' - will be skipped during import";
                }
            }
            
            // Validate phone number format
            if (!empty($row['Student Phone'])) {
                if (!$this->isValidPhoneNumber($row['Student Phone'])) {
                    $warnings[] = "Row {$rowNumber}: Phone number format may be invalid: {$row['Student Phone']}";
                }
            }
            
            // Validate email format
            if (!empty($row['Student Email'])) {
                if (!filter_var($row['Student Email'], FILTER_VALIDATE_EMAIL)) {
                    $warnings[] = "Row {$rowNumber}: Email format may be invalid: {$row['Student Email']}";
                }
            }
            
            // Check for duplicate phone numbers
            $phone = $row['Student Phone'];
            if (!empty($phone)) {
                $duplicateCount = 0;
                foreach ($excelData['data'] as $checkRow) {
                    if ($checkRow['Student Phone'] === $phone) {
                        $duplicateCount++;
                    }
                }
                if ($duplicateCount > 1) {
                    $warnings[] = "Row {$rowNumber}: Duplicate phone number found: {$phone}";
                }
            }
        }
        
        return [
            'valid' => empty($errors),
            'errors' => $errors,
            'warnings' => $warnings,
            'total_records' => count($excelData['data'])
        ];
    }
    
    /**
     * Check if phone number is valid
     */
    private function isValidPhoneNumber($phone)
    {
        // Remove any non-digit characters except +
        $cleanPhone = preg_replace('/[^\d+]/', '', $phone);
        
        // Check if it's a valid Bangladeshi phone number
        if (preg_match('/^(\+?88?)?0?1[3-9]\d{8}$/', $cleanPhone)) {
            return true;
        }
        
        // Check if it's a valid international format
        if (preg_match('/^\+[1-9]\d{1,14}$/', $cleanPhone)) {
            return true;
        }
        
        return false;
    }
    
    /**
     * Transform Excel data to database format
     */
    public function transformData($excelData)
    {
        $transformedData = [];
        
        foreach ($excelData['data'] as $row) {
            $transformedRow = [
                'Student ID' => $row['Student ID'] ?? null,
                'Student Name' => $row['Student Name'] ?? '',
                'Student Email' => $row['Student Email'] ?? null,
                'Student Phone' => $row['Student Phone'] ?? '',
                'Student DOB' => $this->parseDate($row['Student DOB']),
                'Gender' => $row['Gender'] ?? null,
                'Student SID' => $row['Student SID'] ?? null,
                'Current Academic Level' => $row['Current Academic Level'] ?? null,
                'Scholarship Status' => $row['Scholarship Status'] ?? 'ACTIVE',
                'Last Academic Update' => $this->parseDate($row['Last Academic Update']),
                'Father Name' => $row['Father Name'] ?? '',
                'Father Profession' => $row['Father Profession'] ?? null,
                'Mother Name' => $row['Mother Name'] ?? '',
                'Mother Profession' => $row['Mother Profession'] ?? null,
                'Siblings' => $row['Siblings'] ?? null,
                'Family Income' => $row['Family Income'] ?? null,
                'Income Source' => $row['Income Source'] ?? null,
                'Other Scholarships' => $row['Other Scholarships'] ?? null,
                'Reason for Scholarship' => $row['Reason for Scholarship'] ?? null,
                'Reference Name' => $row['Reference Name'] ?? null,
                'Reference Profession' => $row['Reference Profession'] ?? null,
                'Reference Phone' => $row['Reference Phone'] ?? null,
                'User ID' => $row['User ID'] ?? null,
                'User Name' => $row['User Name'] ?? $row['Student Name'] ?? '',
                'User Email' => $row['User Email'] ?? $row['Student Email'] ?? null,
                'User Phone' => $row['User Phone'] ?? $row['Student Phone'] ?? '',
                'User DOB' => $this->parseDate($row['User DOB']),
                'User Type' => $row['User Type'] ?? 'student',
                'Photo URL' => $row['Photo URL'] ?? null,
                'Signature URL' => $row['Signature URL'] ?? null,
                'Account Created' => $this->parseDate($row['Account Created']),
                'Account Updated' => $this->parseDate($row['Account Updated']),
                'Present Division' => $row['Present Division'] ?? null,
                'Present District' => $row['Present District'] ?? null,
                'Present Upazila' => $row['Present Upazila'] ?? null,
                'Present Area' => $row['Present Area'] ?? null,
                'Permanent Division' => $row['Permanent Division'] ?? null,
                'Permanent District' => $row['Permanent District'] ?? null,
                'Permanent Upazila' => $row['Permanent Upazila'] ?? null,
                'Permanent Area' => $row['Permanent Area'] ?? null,
                'Academic Level' => $row['Academic Level'] ?? null,
                'Institution' => $row['Institution'] ?? null,
                'Class/Degree' => $row['Class/Degree'] ?? null,
                'Position' => $row['Position'] ?? null,
                'Marks/CGPA' => $row['Marks/CGPA'] ?? null,
                'Semester' => $row['Semester'] ?? null,
                'Year' => $row['Year'] ?? null,
                'Bank Account Title' => $row['Bank Account Title'] ?? null,
                'Bank Account Type' => $row['Bank Account Type'] ?? null,
                'Bank Account Number' => $row['Bank Account Number'] ?? null,
                'Bank Name' => $row['Bank Name'] ?? null,
                'Branch Name' => $row['Branch Name'] ?? null,
                'Applied Scholarships' => $row['Applied Scholarships'] ?? null,
                'Approved Scholarships' => $row['Approved Scholarships'] ?? null,
                'Monthly Amount' => $this->parseNumeric($row['Monthly Amount']),
                'Payment Status' => $row['Payment Status'] ?? null,
                'Achievements' => $row['Achievements'] ?? null,
                'Documents Submitted' => $row['Documents Submitted'] ?? null,
                'Active Alerts' => $row['Active Alerts'] ?? null,
                'Alert Priority' => $row['Alert Priority'] ?? null,
                'Alert Status' => $row['Alert Status'] ?? null,
                'Academic Milestones' => $row['Academic Milestones'] ?? null,
                'Last Milestone Date' => $this->parseDate($row['Last Milestone Date']),
                'Milestone Status' => $row['Milestone Status'] ?? null
            ];
            
            $transformedData[] = $transformedRow;
        }
        
        return $transformedData;
    }
    
    /**
     * Parse date value
     */
    private function parseDate($value)
    {
        if (empty($value)) {
            return null;
        }
        
        // If it's already a date string, return as is
        if (is_string($value) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return $value;
        }
        
        // Try to parse the date
        try {
            $date = new \DateTime($value);
            return $date->format('Y-m-d');
        } catch (Exception $e) {
            return null;
        }
    }
    
    /**
     * Parse numeric value
     */
    private function parseNumeric($value)
    {
        if (empty($value)) {
            return null;
        }
        
        // Remove non-numeric characters except decimal point
        $cleanValue = preg_replace('/[^\d.]/', '', $value);
        
        if (is_numeric($cleanValue)) {
            return (float) $cleanValue;
        }
        
        return null;
    }
    
    /**
     * Generate import summary
     */
    public function generateImportSummary($excelData, $validation)
    {
        return [
            'file_info' => [
                'total_records' => $validation['total_records'],
                'total_columns' => count($excelData['headers']),
                'headers' => $excelData['headers']
            ],
            'validation' => [
                'valid' => $validation['valid'],
                'error_count' => count($validation['errors']),
                'warning_count' => count($validation['warnings']),
                'errors' => $validation['errors'],
                'warnings' => $validation['warnings']
            ],
            'data_quality' => [
                'records_with_email' => count(array_filter($excelData['data'], fn($row) => !empty($row['Student Email']))),
                'records_with_phone' => count(array_filter($excelData['data'], fn($row) => !empty($row['Student Phone']))),
                'records_with_complete_address' => count(array_filter($excelData['data'], fn($row) => 
                    !empty($row['Present Division']) && !empty($row['Present District'])
                ))
            ]
        ];
    }
}