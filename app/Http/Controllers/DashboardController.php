<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Bonus;
use App\Models\Employee;
use App\Models\Salary;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $month = now()->month;
        $year  = now()->year;

        $totalEmployees  = Employee::where('status', 'active')->count();
        $totalSalaryBill = Employee::where('status', 'active')->sum('base_salary');

        $todayAttendance = Attendance::whereDate('date', today())->where('status', 'hadir')->count();
        $todayAbsent     = Attendance::whereDate('date', today())->where('status', 'alpha')->count();

        $monthlyBonus     = Bonus::whereMonth('date', $month)->whereYear('date', $year)->sum('amount');
        $monthlyDeduction = Attendance::whereMonth('date', $month)->whereYear('date', $year)->sum('deduction');

        // Kehadiran 7 hari terakhir (dengan persentase)
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date   = now()->subDays($i);
            $hadir  = Attendance::whereDate('date', $date)->where('status', 'hadir')->count();
            $izin   = Attendance::whereDate('date', $date)->where('status', 'izin')->count();
            $sakit  = Attendance::whereDate('date', $date)->where('status', 'sakit')->count();
            $alpha  = Attendance::whereDate('date', $date)->where('status', 'alpha')->count();
            $total  = $hadir + $izin + $sakit + $alpha;

            $chartData[] = [
                'date'        => $date->format('d M'),
                'hari'        => $date->translatedFormat('l'),
                'hadir'       => $hadir,
                'izin'        => $izin,
                'sakit'       => $sakit,
                'alpha'       => $alpha,
                'total'       => $total,
                'pct_hadir'   => $total > 0 ? round($hadir / $total * 100) : 0,
                'pct_izin'    => $total > 0 ? round($izin  / $total * 100) : 0,
                'pct_sakit'   => $total > 0 ? round($sakit / $total * 100) : 0,
                'pct_alpha'   => $total > 0 ? round($alpha / $total * 100) : 0,
            ];
        }

        // Rekap kehadiran bulan ini
        $monthlyHadir = Attendance::whereMonth('date', $month)->whereYear('date', $year)->where('status', 'hadir')->count();
        $monthlyIzin  = Attendance::whereMonth('date', $month)->whereYear('date', $year)->where('status', 'izin')->count();
        $monthlySakit = Attendance::whereMonth('date', $month)->whereYear('date', $year)->where('status', 'sakit')->count();
        $monthlyAlpha = Attendance::whereMonth('date', $month)->whereYear('date', $year)->where('status', 'alpha')->count();
        $monthlyTotal = $monthlyHadir + $monthlyIzin + $monthlySakit + $monthlyAlpha;

        // Departemen stats
        $departments = Employee::where('status', 'active')
            ->selectRaw('department, COUNT(*) as total, SUM(base_salary) as total_salary')
            ->groupBy('department')
            ->get();

        return view('dashboard', compact(
            'totalEmployees',
            'totalSalaryBill',
            'todayAttendance',
            'todayAbsent',
            'monthlyBonus',
            'monthlyDeduction',
            'monthlyHadir',
            'monthlyIzin',
            'monthlySakit',
            'monthlyAlpha',
            'monthlyTotal',
            'chartData',
            'departments'
        ));
    }
}
