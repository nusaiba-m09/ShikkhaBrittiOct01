<?php

namespace App\Models;

use App\Scopes\TenantScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class YearlyStatement extends Model
{
    protected $fillable = [
        'year',
        'monthly_breakdown',
        'total_amount',
        'total_charges',
        'total_grand_total',
        'total_students',
        'total_statements',
        'scholarship_breakdown',
        'notes',
        'status'
    ];

    protected $casts = [
        'monthly_breakdown' => 'array',
        'scholarship_breakdown' => 'array',
        'total_amount' => 'decimal:2',
        'total_charges' => 'decimal:2',
        'total_grand_total' => 'decimal:2',
        'year' => 'integer'
    ];

    const STATUS_DRAFT = 'DRAFT';
    const STATUS_FINALIZED = 'FINALIZED';
    const STATUS_ARCHIVED = 'ARCHIVED';

    public static function getStatuses()
    {
        return [
            self::STATUS_DRAFT => 'Draft',
            self::STATUS_FINALIZED => 'Finalized',
            self::STATUS_ARCHIVED => 'Archived'
        ];
    }

    /**
     * Get monthly statements for this year
     */
    public function monthlyStatements()
    {
        return MonthlyStatement::whereYear('month_year', $this->year);
    }

    /**
     * Generate yearly statement from monthly data
     */
    public function generateFromMonthlyData()
    {
        $yearlyData = $this->calculateYearlyData();
        
        $this->update([
            'monthly_breakdown' => $yearlyData['monthly_breakdown'],
            'total_amount' => $yearlyData['total_amount'],
            'total_charges' => $yearlyData['total_charges'],
            'total_grand_total' => $yearlyData['total_grand_total'],
            'total_students' => $yearlyData['total_students'],
            'total_statements' => $yearlyData['total_statements'],
            'scholarship_breakdown' => $yearlyData['scholarship_breakdown']
        ]);
    }

    /**
     * Calculate yearly data from monthly statements
     */
    private function calculateYearlyData()
    {
        $monthlyStatements = MonthlyStatement::whereYear('month_year', $this->year)
            ->with(['student', 'scholarship'])
            ->get();

        $monthlyBreakdown = [];
        $scholarshipBreakdown = [];
        $totalAmount = 0;
        $totalCharges = 0;
        $totalGrandTotal = 0;
        $totalStudents = 0;
        $totalStatements = $monthlyStatements->count();
        $uniqueStudents = collect();

        // Group by month
        for ($month = 1; $month <= 12; $month++) {
            $monthData = $monthlyStatements->filter(function ($statement) use ($month) {
                return date('n', strtotime($statement->month_year)) == $month;
            });

            $monthAmount = $monthData->sum('approved_amount');
            $monthCharges = $monthData->sum('charges');
            $monthGrandTotal = $monthData->sum('grand_total');
            $monthStudents = $monthData->unique('student_id')->count();

            $monthlyBreakdown[$month] = [
                'month_name' => date('F', mktime(0, 0, 0, $month, 1)),
                'amount' => $monthAmount,
                'charges' => $monthCharges,
                'grand_total' => $monthGrandTotal,
                'students' => $monthStudents,
                'statements' => $monthData->count()
            ];

            $totalAmount += $monthAmount;
            $totalCharges += $monthCharges;
            $totalGrandTotal += $monthGrandTotal;
            $totalStudents += $monthStudents;

            // Collect unique students
            $uniqueStudents = $uniqueStudents->merge($monthData->pluck('student_id'));
        }

        // Group by scholarship
        $scholarshipGroups = $monthlyStatements->groupBy('scholarship_id');
        foreach ($scholarshipGroups as $scholarshipId => $statements) {
            $scholarship = $statements->first()->scholarship;
            $scholarshipBreakdown[$scholarshipId] = [
                'scholarship_name' => $scholarship->scholarship_title,
                'level' => $scholarship->level,
                'amount' => $statements->sum('approved_amount'),
                'charges' => $statements->sum('charges'),
                'grand_total' => $statements->sum('grand_total'),
                'students' => $statements->unique('student_id')->count(),
                'statements' => $statements->count()
            ];
        }

        return [
            'monthly_breakdown' => $monthlyBreakdown,
            'total_amount' => $totalAmount,
            'total_charges' => $totalCharges,
            'total_grand_total' => $totalGrandTotal,
            'total_students' => $uniqueStudents->unique()->count(),
            'total_statements' => $totalStatements,
            'scholarship_breakdown' => $scholarshipBreakdown
        ];
    }

    protected static function booted()
    {
        static::addGlobalScope(new TenantScope);

        static::creating(function ($model){
            if (session()->has('tenant_id')) {
                $model->tenant_id = session()->get('tenant_id');
            }
        });
    }
}
