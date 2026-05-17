<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Bonus;
use App\Models\Employee;
use App\Models\Salary;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    /**
     * Laporan rekap gaji bulanan
     */
    public function salaryReport(Request $request)
    {
        $request->validate([
            'month' => 'required|integer|between:1,12',
            'year'  => 'required|integer|min:2020',
        ]);

        $month = $request->month;
        $year  = $request->year;

        $salaries = Salary::with('employee')
            ->where('month', $month)
            ->where('year', $year)
            ->orderBy('employee_id')
            ->get();

        $summary = [
            'total_employees'  => $salaries->count(),
            'total_base'       => $salaries->sum('base_salary'),
            'total_bonus'      => $salaries->sum('total_bonus'),
            'total_deduction'  => $salaries->sum('total_deduction'),
            'total_net'        => $salaries->sum('net_salary'),
            'finalized_count'  => $salaries->where('status', 'finalized')->count(),
            'draft_count'      => $salaries->where('status', 'draft')->count(),
        ];

        return response()->json([
            'salaries' => $salaries,
            'summary'  => $summary,
            'month'    => $month,
            'year'     => $year,
        ]);
    }

    /**
     * Laporan rekap absensi bulanan
     */
    public function attendanceReport(Request $request)
    {
        $request->validate([
            'month' => 'required|integer|between:1,12',
            'year'  => 'required|integer|min:2020',
        ]);

        $month = $request->month;
        $year  = $request->year;

        $employees = Employee::where('status', 'active')
            ->orderBy('department')
            ->orderBy('name')
            ->get();

        $report = $employees->map(function ($emp) use ($month, $year) {
            $attendances = $emp->getAttendanceByMonth($month, $year);
            return [
                'employee'        => $emp,
                'hadir'           => $attendances->where('status', 'hadir')->count(),
                'izin'            => $attendances->where('status', 'izin')->count(),
                'sakit'           => $attendances->where('status', 'sakit')->count(),
                'alpha'           => $attendances->where('status', 'alpha')->count(),
                'total_days'      => $attendances->count(),
                'total_deduction' => $attendances->sum('deduction'),
            ];
        });

        $summary = [
            'total_hadir'     => $report->sum('hadir'),
            'total_izin'      => $report->sum('izin'),
            'total_sakit'     => $report->sum('sakit'),
            'total_alpha'     => $report->sum('alpha'),
            'total_deduction' => $report->sum('total_deduction'),
        ];

        return response()->json([
            'report'  => $report,
            'summary' => $summary,
            'month'   => $month,
            'year'    => $year,
        ]);
    }

    /**
     * Laporan rekap bonus bulanan
     */
    public function bonusReport(Request $request)
    {
        $request->validate([
            'month' => 'required|integer|between:1,12',
            'year'  => 'required|integer|min:2020',
        ]);

        $month = $request->month;
        $year  = $request->year;

        $bonuses = Bonus::with('employee')
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->orderBy('employee_id')
            ->get();

        // Group by employee
        $grouped = $bonuses->groupBy('employee_id')->map(function ($items) {
            return [
                'employee'    => $items->first()->employee,
                'total_bonus' => $items->sum('amount'),
                'items'       => $items,
            ];
        })->values();

        $summary = [
            'total_employees' => $grouped->count(),
            'total_bonus'     => $bonuses->sum('amount'),
            'by_type'         => $bonuses->groupBy('type')->map(fn($g) => $g->sum('amount')),
        ];

        return response()->json([
            'report'  => $grouped,
            'summary' => $summary,
            'month'   => $month,
            'year'    => $year,
        ]);
    }

    /**
     * Statistik per departemen
     */
    public function departmentStats(Request $request)
    {
        $request->validate([
            'month' => 'required|integer|between:1,12',
            'year'  => 'required|integer|min:2020',
        ]);

        $month = $request->month;
        $year  = $request->year;

        $departments = Employee::where('status', 'active')
            ->selectRaw('department, COUNT(*) as total_employees, SUM(base_salary) as total_base_salary')
            ->groupBy('department')
            ->get();

        $stats = $departments->map(function ($dept) use ($month, $year) {
            $empIds = Employee::where('department', $dept->department)
                ->where('status', 'active')
                ->pluck('id');

            $salaries = Salary::whereIn('employee_id', $empIds)
                ->where('month', $month)
                ->where('year', $year)
                ->get();

            $attendance = Attendance::whereIn('employee_id', $empIds)
                ->whereMonth('date', $month)
                ->whereYear('date', $year)
                ->get();

            return [
                'department'       => $dept->department,
                'total_employees'  => $dept->total_employees,
                'total_base'       => $dept->total_base_salary,
                'total_net'        => $salaries->sum('net_salary'),
                'total_bonus'      => $salaries->sum('total_bonus'),
                'total_deduction'  => $salaries->sum('total_deduction'),
                'avg_attendance'   => $dept->total_employees > 0
                    ? round($attendance->where('status', 'hadir')->count() / $dept->total_employees, 1)
                    : 0,
            ];
        });

        return response()->json([
            'stats' => $stats,
            'month' => $month,
            'year'  => $year,
        ]);
    }
}
