<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Bonus;
use App\Models\Employee;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $employees = [
            ['employee_id' => 'EMP001', 'name' => 'Budi Santoso',    'email' => 'budi@example.com',    'phone' => '081234567890', 'position' => 'Manager',          'department' => 'IT',        'base_salary' => 8000000,  'join_date' => '2020-01-15', 'status' => 'active'],
            ['employee_id' => 'EMP002', 'name' => 'Siti Rahayu',     'email' => 'siti@example.com',     'phone' => '081234567891', 'position' => 'Developer',        'department' => 'IT',        'base_salary' => 6000000,  'join_date' => '2021-03-10', 'status' => 'active'],
            ['employee_id' => 'EMP003', 'name' => 'Ahmad Fauzi',     'email' => 'ahmad@example.com',    'phone' => '081234567892', 'position' => 'Designer',         'department' => 'IT',        'base_salary' => 5500000,  'join_date' => '2021-06-01', 'status' => 'active'],
            ['employee_id' => 'EMP004', 'name' => 'Dewi Lestari',    'email' => 'dewi@example.com',     'phone' => '081234567893', 'position' => 'HR Manager',       'department' => 'HR',        'base_salary' => 7000000,  'join_date' => '2019-08-20', 'status' => 'active'],
            ['employee_id' => 'EMP005', 'name' => 'Rudi Hermawan',   'email' => 'rudi@example.com',     'phone' => '081234567894', 'position' => 'Staff HR',         'department' => 'HR',        'base_salary' => 4500000,  'join_date' => '2022-01-05', 'status' => 'active'],
            ['employee_id' => 'EMP006', 'name' => 'Rina Wulandari',  'email' => 'rina@example.com',     'phone' => '081234567895', 'position' => 'Finance Manager',  'department' => 'Finance',   'base_salary' => 7500000,  'join_date' => '2020-05-12', 'status' => 'active'],
            ['employee_id' => 'EMP007', 'name' => 'Hendra Gunawan',  'email' => 'hendra@example.com',   'phone' => '081234567896', 'position' => 'Akuntan',          'department' => 'Finance',   'base_salary' => 5000000,  'join_date' => '2021-09-15', 'status' => 'active'],
            ['employee_id' => 'EMP008', 'name' => 'Maya Sari',       'email' => 'maya@example.com',     'phone' => '081234567897', 'position' => 'Marketing Manager','department' => 'Marketing', 'base_salary' => 7000000,  'join_date' => '2020-11-01', 'status' => 'active'],
            ['employee_id' => 'EMP009', 'name' => 'Doni Prasetyo',   'email' => 'doni@example.com',     'phone' => '081234567898', 'position' => 'Staff Marketing',  'department' => 'Marketing', 'base_salary' => 4000000,  'join_date' => '2022-03-20', 'status' => 'active'],
            ['employee_id' => 'EMP010', 'name' => 'Fitri Handayani', 'email' => 'fitri@example.com',    'phone' => '081234567899', 'position' => 'Operasional',      'department' => 'Operasional','base_salary' => 4500000, 'join_date' => '2022-07-01', 'status' => 'active'],
        ];

        foreach ($employees as $emp) {
            Employee::create($emp);
        }

        // Seed absensi bulan ini
        $month = now()->month;
        $year  = now()->year;
        $allEmployees = Employee::all();

        for ($day = 1; $day <= now()->day; $day++) {
            $date = \Carbon\Carbon::create($year, $month, $day);
            if ($date->isWeekend()) continue;

            foreach ($allEmployees as $emp) {
                $rand   = rand(1, 10);
                $status = match (true) {
                    $rand <= 7  => 'hadir',
                    $rand == 8  => 'izin',
                    $rand == 9  => 'sakit',
                    default     => 'alpha',
                };

                $workingDaysPerMonth = 22;
                $dailySalary         = $emp->base_salary / $workingDaysPerMonth;
                $deduction = match ($status) {
                    'alpha' => round($dailySalary * 1.5, 2),
                    'izin'  => round($dailySalary * 0.5, 2),
                    default => 0,
                };

                Attendance::create([
                    'employee_id' => $emp->id,
                    'date'        => $date->format('Y-m-d'),
                    'status'      => $status,
                    'check_in'    => $status === 'hadir' ? '08:00' : null,
                    'check_out'   => $status === 'hadir' ? '17:00' : null,
                    'deduction'   => $deduction,
                ]);
            }
        }

        // Seed bonus bulan ini
        $bonusTypes = ['Kinerja', 'Kehadiran', 'Lembur', 'Proyek'];
        foreach ($allEmployees->take(5) as $emp) {
            Bonus::create([
                'employee_id' => $emp->id,
                'type'        => $bonusTypes[array_rand($bonusTypes)],
                'amount'      => rand(200000, 1500000),
                'date'        => now()->format('Y-m-d'),
                'description' => 'Bonus otomatis dari seeder',
            ]);
        }
    }
}
