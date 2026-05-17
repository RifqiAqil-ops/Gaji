<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    // Potongan per hari berdasarkan status (digunakan di calculateDeduction)
    const DEDUCTION_ALPHA = 1.5; // 1.5x gaji harian untuk alpha
    const DEDUCTION_SAKIT = 0.0; // Sakit tidak dipotong (dengan surat)
    const DEDUCTION_IZIN  = 0.5; // 0.5x gaji harian untuk izin

    public function index()
    {
        return view('attendances.index');
    }

    public function getData(Request $request)
    {
        $month = $request->month ?? now()->month;
        $year  = $request->year  ?? now()->year;

        $query = Attendance::with('employee')
            ->whereMonth('date', $month)
            ->whereYear('date', $year);

        if ($request->employee_id) {
            $query->where('employee_id', $request->employee_id);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $attendances = $query->orderBy('date', 'desc')->paginate(15);

        return response()->json([
            'data' => $attendances->items(),
            'meta' => [
                'current_page' => $attendances->currentPage(),
                'last_page'    => $attendances->lastPage(),
                'from'         => $attendances->firstItem(),
                'to'           => $attendances->lastItem(),
                'total'        => $attendances->total(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'date'        => 'required|date',
            'status'      => 'required|in:hadir,izin,sakit,alpha',
            'check_in'    => 'nullable|date_format:H:i',
            'check_out'   => 'nullable|date_format:H:i',
            'notes'       => 'nullable|string|max:500',
        ]);

        $employee  = Employee::findOrFail($request->employee_id);
        $deduction = $this->calculateDeduction($employee->base_salary, $request->status);

        $attendance = Attendance::updateOrCreate(
            ['employee_id' => $request->employee_id, 'date' => $request->date],
            [
                'status'    => $request->status,
                'check_in'  => $request->check_in,
                'check_out' => $request->check_out,
                'notes'     => $request->notes,
                'deduction' => $deduction,
            ]
        );

        return response()->json([
            'success'   => true,
            'message'   => 'Absensi berhasil disimpan.',
            'data'      => $attendance->load('employee'),
            'deduction' => $deduction,
        ]);
    }

    public function bulkStore(Request $request)
    {
        $request->validate([
            'date'        => 'required|date',
            'attendances' => 'required|array',
            'attendances.*.employee_id' => 'required|exists:employees,id',
            'attendances.*.status'      => 'required|in:hadir,izin,sakit,alpha',
            'attendances.*.check_in'    => 'nullable|date_format:H:i',
            'attendances.*.check_out'   => 'nullable|date_format:H:i',
            'attendances.*.notes'       => 'nullable|string|max:500',
        ]);

        $saved = [];
        foreach ($request->attendances as $item) {
            $employee  = Employee::findOrFail($item['employee_id']);
            $deduction = $this->calculateDeduction($employee->base_salary, $item['status']);

            $attendance = Attendance::updateOrCreate(
                ['employee_id' => $item['employee_id'], 'date' => $request->date],
                [
                    'status'    => $item['status'],
                    'check_in'  => $item['check_in'] ?? null,
                    'check_out' => $item['check_out'] ?? null,
                    'notes'     => $item['notes'] ?? null,
                    'deduction' => $deduction,
                ]
            );
            $saved[] = $attendance;
        }

        return response()->json([
            'success' => true,
            'message' => count($saved) . ' data absensi berhasil disimpan.',
            'data'    => $saved,
        ]);
    }

    public function show(Attendance $attendance)
    {
        return response()->json($attendance->load('employee'));
    }

    public function update(Request $request, Attendance $attendance)
    {
        $request->validate([
            'status'    => 'required|in:hadir,izin,sakit,alpha',
            'check_in'  => 'nullable|date_format:H:i',
            'check_out' => 'nullable|date_format:H:i',
            'notes'     => 'nullable|string|max:500',
        ]);

        $deduction = $this->calculateDeduction($attendance->employee->base_salary, $request->status);

        $attendance->update([
            'status'    => $request->status,
            'check_in'  => $request->check_in,
            'check_out' => $request->check_out,
            'notes'     => $request->notes,
            'deduction' => $deduction,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Absensi berhasil diperbarui.',
            'data'    => $attendance->load('employee'),
        ]);
    }

    public function destroy(Attendance $attendance)
    {
        $attendance->delete();
        return response()->json(['success' => true, 'message' => 'Absensi berhasil dihapus.']);
    }

    public function getSummary(Request $request)
    {
        $month = $request->month ?? now()->month;
        $year  = $request->year  ?? now()->year;

        $employees = Employee::where('status', 'active')->get();
        $summary   = [];

        foreach ($employees as $emp) {
            $attendances = $emp->getAttendanceByMonth($month, $year);
            $summary[]   = [
                'employee'        => $emp,
                'hadir'           => $attendances->where('status', 'hadir')->count(),
                'izin'            => $attendances->where('status', 'izin')->count(),
                'sakit'           => $attendances->where('status', 'sakit')->count(),
                'alpha'           => $attendances->where('status', 'alpha')->count(),
                'total_deduction' => $attendances->sum('deduction'),
            ];
        }

        return response()->json($summary);
    }

    private function calculateDeduction(float $baseSalary, string $status): float
    {
        // Hitung hari kerja dalam sebulan (rata-rata 22 hari)
        $workingDaysPerMonth = 22;
        $dailySalary         = $baseSalary / $workingDaysPerMonth;

        return match ($status) {
            'alpha' => round($dailySalary * self::DEDUCTION_ALPHA, 2),
            'izin'  => round($dailySalary * self::DEDUCTION_IZIN, 2),
            'sakit' => self::DEDUCTION_SAKIT,
            default => 0,
        };
    }
}
