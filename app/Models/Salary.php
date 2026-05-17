<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Salary extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'month',
        'year',
        'base_salary',
        'total_bonus',
        'total_deduction',
        'net_salary',
        'working_days',
        'present_days',
        'absent_days',
        'sick_days',
        'permission_days',
        'status',
    ];

    protected $casts = [
        'base_salary'     => 'decimal:2',
        'total_bonus'     => 'decimal:2',
        'total_deduction' => 'decimal:2',
        'net_salary'      => 'decimal:2',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
