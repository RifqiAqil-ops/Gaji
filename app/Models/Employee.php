<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'name',
        'email',
        'phone',
        'position',
        'department',
        'base_salary',
        'join_date',
        'status',
        'photo',
    ];

    protected $casts = [
        'join_date'   => 'date',
        'base_salary' => 'decimal:2',
    ];

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function bonuses()
    {
        return $this->hasMany(Bonus::class);
    }

    public function salaries()
    {
        return $this->hasMany(Salary::class);
    }

    public function getAttendanceByMonth(int $month, int $year)
    {
        return $this->attendances()
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->get();
    }

    public function getBonusByMonth(int $month, int $year)
    {
        return $this->bonuses()
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->get();
    }
}
