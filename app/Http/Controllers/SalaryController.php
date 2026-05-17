<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Bonus;
use App\Models\Employee;
use App\Models\Salary;
use Illuminate\Http\Request;

class SalaryController extends Controller
{
    public function index()
    {
        return view('salaries.index');
    }

    public function getData(Request $request)
    {
        $month = $request->month ?? now()->month;
        $year  = $request->year  ?? now()->year;

        $query = Salary::with('employee')
            ->where('month', $month)
            ->where('year', $year);

        if ($request->employee_id) {
            $query->where('employee_id', $request->employee_id);
        }

        $salaries = $query->orderBy('created_at', 'desc')->paginate(15);

        return response()->json([
            'data' => $salaries->items(),
            'meta' => [
                'current_page' => $salaries->currentPage(),
                'last_page'    => $salaries->lastPage(),
                'from'         => $salaries->firstItem(),
                'to'           => $salaries->lastItem(),
                'total'        => $salaries->total(),
            ],
        ]);
    }

    public function calculate(Request $request)
    {
        $request->validate([
            'month' => 'required|integer|between:1,12',
            'year'  => 'required|integer|min:2020',
        ]);

        $month     = $request->month;
        $year      = $request->year;
        $employees = Employee::where('status', 'active')->get();
        $results   = [];

        foreach ($employees as $employee) {
            $salary = $this->calculateEmployeeSalary($employee, $month, $year);
            $results[] = $salary;
        }

        return response()->json([
            'success' => true,
            'message' => 'Gaji berhasil dihitung untuk ' . count($results) . ' karyawan.',
            'data'    => $results,
        ]);
    }

    public function calculateSingle(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'month'       => 'required|integer|between:1,12',
            'year'        => 'required|integer|min:2020',
        ]);

        $employee = Employee::where('id', $request->employee_id)
            ->where('status', 'active')
            ->firstOrFail();

        $salary = $this->calculateEmployeeSalary($employee, $request->month, $request->year);

        return response()->json([
            'success' => true,
            'message' => 'Gaji berhasil dihitung.',
            'data'    => $salary,
        ]);
    }

    public function show(Salary $salary)
    {
        return response()->json($salary->load('employee'));
    }

    public function getSlip(Salary $salary)
    {
        $salary->load('employee');
        $month = $salary->month;
        $year  = $salary->year;

        $attendances = Attendance::where('employee_id', $salary->employee_id)
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->get();

        $bonuses = Bonus::where('employee_id', $salary->employee_id)
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->get();

        return response()->json([
            'salary'      => $salary,
            'attendances' => $attendances,
            'bonuses'     => $bonuses,
        ]);
    }

    public function finalize(Request $request)
    {
        $request->validate([
            'month' => 'required|integer|between:1,12',
            'year'  => 'required|integer|min:2020',
        ]);

        Salary::where('month', $request->month)
            ->where('year', $request->year)
            ->update(['status' => 'finalized']);

        return response()->json([
            'success' => true,
            'message' => 'Semua gaji bulan ini telah difinalisasi.',
        ]);
    }

    private function calculateEmployeeSalary(Employee $employee, int $month, int $year): Salary
    {
        $attendances = $employee->getAttendanceByMonth($month, $year);
        $bonuses     = $employee->getBonusByMonth($month, $year);

        $presentDays    = $attendances->where('status', 'hadir')->count();
        $absentDays     = $attendances->where('status', 'alpha')->count();
        $sickDays       = $attendances->where('status', 'sakit')->count();
        $permissionDays = $attendances->where('status', 'izin')->count();
        $totalDeduction = $attendances->sum('deduction');
        $totalBonus     = $bonuses->sum('amount');
        $workingDays    = $presentDays + $absentDays + $sickDays + $permissionDays;
        $netSalary      = $employee->base_salary + $totalBonus - $totalDeduction;

        $salary = Salary::updateOrCreate(
            ['employee_id' => $employee->id, 'month' => $month, 'year' => $year],
            [
                'base_salary'     => $employee->base_salary,
                'total_bonus'     => $totalBonus,
                'total_deduction' => $totalDeduction,
                'net_salary'      => max(0, $netSalary),
                'working_days'    => $workingDays,
                'present_days'    => $presentDays,
                'absent_days'     => $absentDays,
                'sick_days'       => $sickDays,
                'permission_days' => $permissionDays,
                'status'          => 'draft',
            ]
        );

        return $salary->load('employee');
    }
}
