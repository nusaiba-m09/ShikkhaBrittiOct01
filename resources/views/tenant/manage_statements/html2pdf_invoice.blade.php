<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shikkha Britti - Monthly Statement</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Raleway:wght@400;500&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.min.js"></script>
    <style>
        /* Custom styles to enhance the vintage aesthetic */
        body {
            font-family: 'Raleway', sans-serif;
            background-color: #F8F5F2; /* Creamy background */
            margin: 0;
            padding: 0;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Playfair Display', serif;
        }
        
        .invoice-box {
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.08);
            border: 1px solid #e0e0e0;
            background-color: #ffffff;
            max-width: 100%;
            overflow-x: auto;
        }
        
        .vintage-header {
            border-bottom: 2px solid #D3C5B7; /* Muted brown border */
            padding-bottom: 1rem;
        }
        
        .vintage-table th {
            background-color: #F0EBE5; /* Light beige for table header */
            color: #5D5249;
            font-weight: 500;
        }
        
        .vintage-table tr:nth-child(even) {
            background-color: #F9F7F5;
        }
        
        .vintage-footer {
            border-top: 2px solid #D3C5B7;
            padding-top: 1rem;
            color: #6c757d;
        }
        
        .total-section {
            background-color: #F9F7F5;
        }
        
        .download-btn {
            background-color: #5D5249;
            transition: background-color 0.3s ease;
        }
        
        .download-btn:hover {
            background-color: #4a423b;
        }

        .download-btn:disabled {
            background-color: #9e958e;
            cursor: not-allowed;
        }
        
        /* Page break controls for PDF */
        .page-break {
            page-break-before: always;
        }
        
        .no-break {
            page-break-inside: avoid;
        }
        
        /* Table header repetition */
        .vintage-table thead {
            display: table-header-group;
        }
        
        .vintage-table tbody {
            display: table-row-group;
        }
        
        /* Ensure rows don't break across pages */
        .vintage-table tr {
            page-break-inside: avoid;
        }
        
        .vintage-table {
            border-collapse: collapse;
            width: 100%;
            margin: 0 auto;
        }

        .vintage-table th,
        .vintage-table td {
            padding: 8px 6px;
            text-align: left;
            vertical-align: top;
            word-wrap: break-word;
            overflow-wrap: break-word;
            font-size: 0.8rem;
        }
        
        .vintage-table th {
            white-space: normal;
            font-weight: 600;
            font-size: 0.7rem;
            line-height: 1.2;
            vertical-align: middle;
            text-transform: uppercase;
        }

        /* Responsive column widths */
        .vintage-table .col-sl { width: 5%; }
        .vintage-table .col-name { width: 20%; }
        .vintage-table .col-phone { width: 12%; }
        .vintage-table .col-amount { width: 12%; text-align: right; }
        .vintage-table .col-charges { width: 10%; text-align: right; }
        .vintage-table .col-total { width: 12%; text-align: right; }
        .vintage-table .col-type { width: 12%; text-align: center; }
        .vintage-table .col-payee { width: 17%; }
        
        /* Print and PDF specific styles */
        @media print {
            body {
                background-color: #fff;
            }
            .download-btn, #alert-modal {
                display: none;
            }
            .invoice-box {
                box-shadow: none;
                border: none;
                margin: 0;
                padding: 0;
            }
            
            .vintage-table {
                page-break-inside: auto;
            }
            
            .vintage-table tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }
            
            .vintage-table thead {
                display: table-header-group;
            }
            
            .vintage-table tfoot {
                display: table-footer-group;
            }
            
            @page {
                size: A4 portrait;
                margin: 10mm;
            }
        }
    </style>
</head>
<body class="text-gray-800 antialiased p-4 sm:p-8">
    <div class="max-w-5xl mx-auto mb-4 text-center">
        <button id="download-pdf" class="download-btn text-white font-bold py-2 px-6 rounded-lg shadow-md hover:shadow-lg">
            Download PDF
        </button>
    </div>
    <div class="invoice-box w-full p-4 rounded-lg">
        
        <!-- Items Table -->
        <main>
            <table id="statement-table" class="w-full text-left rounded-lg overflow-hidden vintage-table">
                <thead class="table-header">
                    <tr>
                        <th colspan="8" class="p-0">
                            <div class="p-4 no-break">
                                <!-- Top section: Title and Statement Details -->
                                <div class="vintage-header flex justify-between items-start flex-wrap gap-4 mb-8">
                                    <div>
                                        <h1 class="text-3xl font-bold text-gray-800 mb-2">MONTHLY STATEMENT</h1>
                                        <p class="text-gray-600">Shikkha Britti Foundation</p>
                                    </div>
                                    <div class="text-left sm:text-right">
                                        <h2 class="text-xl font-semibold text-gray-700">Statement # {{ str_pad($statements->count(), 6, '0', STR_PAD_LEFT) }}</h2>
                                        <p class="text-sm text-gray-500 mt-1">Period: {{ $display_month }}</p>
                                    </div>
                                </div>

                                <!-- Bottom section: Billing Addresses -->
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 mb-8">
                                    <div>
                                        <h3 class="text-base font-semibold text-gray-600 mb-2 border-b pb-1">Bill From</h3>
                                        <p class="text-sm font-medium">Shikkha Britti Foundation</p>
                                        <p class="text-sm">House 15, Road 8, Dhanmondi</p>
                                        <p class="text-sm">Dhaka 1205, Bangladesh</p>
                                        <p class="text-sm">contact@shikkhabritti.org</p>
                                    </div>
                                    <div class="text-left sm:text-right">
                                        <h3 class="text-base font-semibold text-gray-600 mb-1 border-b pb-1">Bill To</h3>
                                        <p class="font-bold text-sm">Donors</p>
                                        <p class="text-sm">Monthly Distribution Program</p>
                                        <p class="text-sm">{{ $display_month }} Cycle</p>
                                        <p class="text-sm">Bangladesh</p>
                                    </div>
                                </div>
                            </div>
                        </th>
                    </tr>
                    <tr>
                        <th class="col-sl text-center">SL</th>
                        <th class="col-name">Student Name</th>
                        <th class="col-phone">Phone</th>
                        <th class="col-amount">Scholarship<br>Amount</th>
                        <th class="col-charges">Charges</th>
                        <th class="col-total">Total</th>
                        <th class="col-type">Account<br>Type</th>
                        <th class="col-payee">Payee</th>
                    </tr>
                </thead>
                <tbody class="table-body">
                    @php $globalCounter = 1; @endphp
                    @forelse($grouped_statements as $payeeName => $payeeStatements)
                        {{-- Payee Group Header --}}
                        <tr class="bg-gray-100 font-bold no-break">
                            <td colspan="8" class="text-left px-4 py-3" style="background-color: #F0EBE5; border-top: 2px solid #D3C5B7; border-bottom: 1px solid #D3C5B7;">
                                <div class="flex justify-between items-center">
                                    <div>
                                        <span class="text-lg">📋 {{ $payeeName }}</span>
                                        @if($payeeStatements->first()->student && $payeeStatements->first()->student->coordinator_id && $payeeStatements->first()->student->coordinator)
                                            <div class="text-sm text-gray-700 mt-1">
                                                <span>{{ $payeeStatements->first()->student->coordinator->coordinator_account_institution ?? '' }}</span>
                                                @if($payeeStatements->first()->student->coordinator->coordinator_account_number)
                                                    <span class="font-mono">A/C: {{ $payeeStatements->first()->student->coordinator->coordinator_account_number }}</span>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                    <div class="text-sm">
                                        <span class="text-gray-600">Students: {{ $payeeStatements->count() }}</span>
                                        <span class="ml-4 text-gray-900">Total: {{ number_format($payeeStatements->sum('grand_total'), 2) }}</span>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        
                        {{-- Payee's Students --}}
                        @foreach($payeeStatements as $statement)
                        <tr class="border-b border-gray-200 table-row hover:bg-gray-50">
                            <td class="text-center font-medium">{{ $globalCounter++ }}</td>
                            <td class="font-medium student-name" title="{{ $statement->student->name ?? 'N/A' }}">{{ $statement->student->name ?? 'N/A' }}</td>
                            <td class="phone-number">{{ $statement->student->phone ?? 'N/A' }}</td>
                            <td class="text-right font-mono">{{ number_format($statement->approved_amount ?? 0, 2) }}</td>
                            <td class="text-right font-mono">{{ number_format($statement->charges ?? 0, 2) }}</td>
                            <td class="text-right font-mono font-medium">{{ number_format($statement->grand_total ?? 0, 2) }}</td>
                            <td class="text-center account-type">
                                @if($statement->account)
                                    @php
                                        $accountType = $statement->account->account_type ?? 'BANK';
                                        if (strtoupper($accountType) === 'DEFAULT') {
                                            $accountType = 'Local Guardian';
                                        }
                                    @endphp
                                    {{ $accountType }}
                                @else
                                    N/A
                                @endif
                            </td>
                            <td class="text-center payee-info">
                                {{ $payeeName }}
                            </td>
                        </tr>
                        @endforeach
                        
                        {{-- Group Subtotal --}}
                        <tr class="font-semibold bg-gray-50 no-break" style="background-color: #F9F7F5;">
                            <td colspan="3" class="text-right px-4 py-2">Subtotal for {{ $payeeName }}:</td>
                            <td class="text-right font-mono">{{ number_format($payeeStatements->sum('approved_amount'), 2) }}</td>
                            <td class="text-right font-mono">{{ number_format($payeeStatements->sum('charges'), 2) }}</td>
                            <td class="text-right font-mono font-bold">{{ number_format($payeeStatements->sum('grand_total'), 2) }}</td>
                            <td colspan="2"></td>
                        </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center">No statements found for the selected criteria.</td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot class="table-footer-group">
                    <tr>
                        <td colspan="8" class="p-0">
                            <div class="p-4">
                                <section class="flex justify-end mt-6 no-break">
                                    <div class="w-full max-w-sm">
                                        <div class="total-section p-4 rounded-lg">
                                            <div class="flex justify-between text-gray-600 text-sm mb-1">
                                                <span>Total Scholarship</span>
                                                <span class="font-mono">{{ number_format($total_scholarship_amount, 2) }}</span>
                                            </div>
                                            <div class="flex justify-between text-gray-600 text-sm mb-1">
                                                <span>Total Charges (2%)</span>
                                                <span class="font-mono">{{ number_format($total_charges, 2) }}</span>
                                            </div>
                                            @if(($office_rent ?? 0) > 0)
                                            <div class="flex justify-between text-gray-600 text-sm mb-1">
                                                <span>Office Rent</span>
                                                <span class="font-mono">{{ number_format($office_rent, 2) }}</span>
                                            </div>
                                            @endif
                                            @if(($coordinator_salary ?? 0) > 0)
                                            <div class="flex justify-between text-gray-600 text-sm mb-2">
                                                <span>Coordinator Salary</span>
                                                <span class="font-mono">{{ number_format($coordinator_salary, 2) }}</span>
                                            </div>
                                            @endif
                                            <div class="flex justify-between font-bold text-lg text-gray-800 border-t-2 border-gray-300 pt-2 mt-2">
                                                <span>Final Total</span>
                                                <span class="font-mono">{{ number_format($final_total, 2) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </section>
                                <footer class="vintage-footer text-xs text-center no-break mt-8">
                                    <div class="mb-2">
                                        <h4 class="font-semibold mb-1 text-sm">Contact Information</h4>
                                        <p>Shikkha Britti Foundation | House 15, Road 8, Dhanmondi, Dhaka 1205, Bangladesh</p>
                                        <p>Phone: +880-2-9661234 | Email: contact@shikkhabritti.org</p>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold mb-1 text-sm">Payment Methods</h4>
                                        <p>Bank Transfer | Mobile Financial Services | Coordinator Distribution</p>
                                        <p class="text-xs text-gray-500 mt-2">Generated on {{ date('F d, Y \a\t H:i:s') }}</p>
                                    </div>
                                </footer>
                            </div>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </main>
    </div>

    <!-- Custom Alert Modal -->
    <div id="alert-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full flex items-center justify-center z-50" style="display: none;">
        <div class="relative mx-auto p-5 border w-11/12 sm:w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3 text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                    <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </div>
                <h3 class="text-lg leading-6 font-medium text-gray-900 mt-2">PDF Generation Failed</h3>
                <div class="mt-2 px-7 py-3">
                    <p class="text-sm text-gray-500">
                        An error occurred while generating the PDF. Please try again.
                    </p>
                </div>
                <div class="items-center px-4 py-3">
                    <button id="close-modal-btn" class="px-4 py-2 bg-red-500 text-white text-base font-medium rounded-md w-full shadow-sm hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-300">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const downloadBtn = document.getElementById('download-pdf');
        const alertModal = document.getElementById('alert-modal');
        const closeModalBtn = document.getElementById('close-modal-btn');
        
        function showAlert() {
            alertModal.style.display = 'flex';
        }

        function hideAlert() {
            alertModal.style.display = 'none';
        }

        closeModalBtn.addEventListener('click', hideAlert);

        // PDF generation with responsive handling
        downloadBtn.addEventListener('click', function () {
            const invoiceElement = document.querySelector('.invoice-box');
            
            const opt = {
                margin: 0.2, 
                filename: 'shikkha_britti_statement_{{ $display_month }}.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { 
                    scale: 2,
                    useCORS: true,
                    allowTaint: true,
                    letterRendering: true
                },
                jsPDF: { 
                    unit: 'in', 
                    format: 'a4', 
                    orientation: 'portrait',
                    compress: true
                },
                pagebreak: { mode: ['css', 'legacy'] }
            };
            
            // Show loading state
            this.textContent = 'Generating PDF...';
            this.disabled = true;
            
            // Generate PDF
            html2pdf().set(opt).from(invoiceElement).save().then(() => {
                // Reset button state
                this.textContent = 'Download PDF';
                this.disabled = false;
            }).catch((error) => {
                console.error('PDF generation failed:', error);
                this.textContent = 'Download PDF';
                this.disabled = false;
                showAlert(); // Use custom modal instead of alert
            });
        });
    </script>
</body>
</html>
