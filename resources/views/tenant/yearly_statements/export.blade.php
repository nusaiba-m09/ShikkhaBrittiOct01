<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yearly Statement - {{ $yearlyStatement->year }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f8f9fa;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 3px solid #007bff;
        }
        .header h1 {
            color: #007bff;
            margin: 0;
            font-size: 2.5rem;
        }
        .header h2 {
            color: #6c757d;
            margin: 10px 0 0 0;
            font-size: 1.5rem;
            font-weight: normal;
        }
        .summary-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 30px;
        }
        .summary-section h3 {
            margin: 0 0 20px 0;
            font-size: 1.5rem;
        }
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        .summary-item {
            text-align: center;
            background: rgba(255,255,255,0.1);
            padding: 15px;
            border-radius: 8px;
        }
        .summary-value {
            font-size: 1.8rem;
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }
        .summary-label {
            font-size: 0.9rem;
            opacity: 0.9;
        }
        .section {
            margin-bottom: 30px;
        }
        .section h3 {
            color: #495057;
            border-bottom: 2px solid #dee2e6;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .monthly-breakdown {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 15px;
        }
        .month-card {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            background: #f8f9fa;
        }
        .month-card h4 {
            margin: 0 0 15px 0;
            color: #495057;
            font-size: 1.1rem;
        }
        .month-stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }
        .month-stat {
            text-align: center;
        }
        .month-stat-value {
            font-weight: bold;
            color: #28a745;
            font-size: 1.1rem;
        }
        .month-stat-label {
            color: #6c757d;
            font-size: 0.85rem;
        }
        .scholarship-breakdown {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 15px;
        }
        .scholarship-card {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            background: #f8f9fa;
        }
        .scholarship-card h4 {
            margin: 0 0 10px 0;
            color: #495057;
            font-size: 1.1rem;
        }
        .scholarship-level {
            color: #6c757d;
            font-size: 0.9rem;
            margin-bottom: 15px;
        }
        .scholarship-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }
        .scholarship-stat {
            text-align: center;
        }
        .scholarship-stat-value {
            font-weight: bold;
            color: #007bff;
            font-size: 1rem;
        }
        .scholarship-stat-label {
            color: #6c757d;
            font-size: 0.8rem;
        }
        .detailed-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .detailed-table th,
        .detailed-table td {
            border: 1px solid #dee2e6;
            padding: 8px 12px;
            text-align: left;
        }
        .detailed-table th {
            background-color: #007bff;
            color: white;
            font-weight: bold;
        }
        .detailed-table tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        .status-badge {
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        .status-PAID {
            background-color: #28a745;
            color: white;
        }
        .status-PENDING {
            background-color: #ffc107;
            color: #212529;
        }
        .notes-section {
            background: #e3f2fd;
            border: 1px solid #2196f3;
            border-radius: 8px;
            padding: 20px;
            margin-top: 30px;
        }
        .notes-section h4 {
            color: #1976d2;
            margin: 0 0 10px 0;
        }
        .footer {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
            color: #6c757d;
        }
        @media print {
            body {
                background-color: white;
            }
            .container {
                box-shadow: none;
                padding: 0;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>Shikkha Britti</h1>
            <h2>Yearly Statement - {{ $yearlyStatement->year }}</h2>
            <p>Generated on: {{ date('F d, Y \a\t H:i:s') }}</p>
        </div>

        <!-- Summary Section -->
        <div class="summary-section">
            <h3>Year {{ $yearlyStatement->year }} - Financial Summary</h3>
            <div class="summary-grid">
                <div class="summary-item">
                    <span class="summary-value">{{ number_format($yearlyStatement->total_amount, 2) }}</span>
                    <span class="summary-label">Total Amount (BDT)</span>
                </div>
                <div class="summary-item">
                    <span class="summary-value">{{ number_format($yearlyStatement->total_charges, 2) }}</span>
                    <span class="summary-label">Total Charges (BDT)</span>
                </div>
                <div class="summary-item">
                    <span class="summary-value">{{ number_format($yearlyStatement->total_grand_total, 2) }}</span>
                    <span class="summary-label">Grand Total (BDT)</span>
                </div>
                <div class="summary-item">
                    <span class="summary-value">{{ $yearlyStatement->total_students }}</span>
                    <span class="summary-label">Total Students</span>
                </div>
                <div class="summary-item">
                    <span class="summary-value">{{ $yearlyStatement->total_statements }}</span>
                    <span class="summary-label">Total Statements</span>
                </div>
                <div class="summary-item">
                    <span class="summary-value">{{ $yearlyStatement->status }}</span>
                    <span class="summary-label">Status</span>
                </div>
            </div>
        </div>

        <!-- Monthly Breakdown -->
        @if($yearlyStatement->monthly_breakdown)
            <div class="section">
                <h3>Monthly Breakdown</h3>
                <div class="monthly-breakdown">
                    @foreach($yearlyStatement->monthly_breakdown as $month => $data)
                        @if($data['statements'] > 0)
                            <div class="month-card">
                                <h4>{{ $data['month_name'] }}</h4>
                                <div class="month-stats">
                                    <div class="month-stat">
                                        <span class="month-stat-value">{{ number_format($data['amount'], 2) }}</span>
                                        <div class="month-stat-label">Amount (BDT)</div>
                                    </div>
                                    <div class="month-stat">
                                        <span class="month-stat-value">{{ number_format($data['charges'], 2) }}</span>
                                        <div class="month-stat-label">Charges (BDT)</div>
                                    </div>
                                    <div class="month-stat">
                                        <span class="month-stat-value">{{ number_format($data['grand_total'], 2) }}</span>
                                        <div class="month-stat-label">Total (BDT)</div>
                                    </div>
                                    <div class="month-stat">
                                        <span class="month-stat-value">{{ $data['students'] }}</span>
                                        <div class="month-stat-label">Students</div>
                                    </div>
                                    <div class="month-stat">
                                        <span class="month-stat-value">{{ $data['statements'] }}</span>
                                        <div class="month-stat-label">Statements</div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Scholarship Breakdown -->
        @if($yearlyStatement->scholarship_breakdown)
            <div class="section">
                <h3>Scholarship Breakdown</h3>
                <div class="scholarship-breakdown">
                    @foreach($yearlyStatement->scholarship_breakdown as $scholarshipId => $data)
                        <div class="scholarship-card">
                            <h4>{{ $data['scholarship_name'] }}</h4>
                            <div class="scholarship-level">{{ $data['level'] }}</div>
                            <div class="scholarship-stats">
                                <div class="scholarship-stat">
                                    <span class="scholarship-stat-value">{{ number_format($data['amount'], 2) }}</span>
                                    <div class="scholarship-stat-label">Amount (BDT)</div>
                                </div>
                                <div class="scholarship-stat">
                                    <span class="scholarship-stat-value">{{ number_format($data['charges'], 2) }}</span>
                                    <div class="scholarship-stat-label">Charges (BDT)</div>
                                </div>
                                <div class="scholarship-stat">
                                    <span class="scholarship-stat-value">{{ number_format($data['grand_total'], 2) }}</span>
                                    <div class="scholarship-stat-label">Total (BDT)</div>
                                </div>
                                <div class="scholarship-stat">
                                    <span class="scholarship-stat-value">{{ $data['students'] }}</span>
                                    <div class="scholarship-stat-label">Students</div>
                                </div>
                                <div class="scholarship-stat">
                                    <span class="scholarship-stat-value">{{ $data['statements'] }}</span>
                                    <div class="scholarship-stat-label">Statements</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Detailed Monthly Data -->
        @if($monthlyData->count() > 0)
            <div class="section">
                <h3>Detailed Monthly Statements</h3>
                <table class="detailed-table">
                    <thead>
                        <tr>
                            <th>Month</th>
                            <th>Student Name</th>
                            <th>Student ID</th>
                            <th>Scholarship</th>
                            <th>Amount (BDT)</th>
                            <th>Charges (BDT)</th>
                            <th>Total (BDT)</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($monthlyData as $month => $statements)
                            @foreach($statements as $statement)
                                <tr>
                                    <td>{{ $month }}</td>
                                    <td>{{ $statement->student->name }}</td>
                                    <td>{{ $statement->student->sid }}</td>
                                    <td>{{ $statement->scholarship->scholarship_title }}</td>
                                    <td>{{ number_format($statement->approved_amount, 2) }}</td>
                                    <td>{{ number_format($statement->charges, 2) }}</td>
                                    <td>{{ number_format($statement->grand_total, 2) }}</td>
                                    <td>
                                        <span class="status-badge status-{{ $statement->status }}">
                                            {{ $statement->status }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <!-- Notes Section -->
        @if($yearlyStatement->notes)
            <div class="notes-section">
                <h4>Notes</h4>
                <p>{{ $yearlyStatement->notes }}</p>
            </div>
        @endif

        <!-- Footer -->
        <div class="footer">
            <p>This report was generated automatically by the Shikkha Britti Management System</p>
            <p>For any questions or clarifications, please contact the administration.</p>
        </div>
    </div>

    <script>
        // Auto-print when page loads
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>
