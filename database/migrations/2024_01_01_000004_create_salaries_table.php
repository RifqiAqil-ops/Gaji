<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->onDelete('cascade');
            $table->integer('month'); // 1-12
            $table->integer('year');
            $table->decimal('base_salary', 15, 2)->default(0);
            $table->decimal('total_bonus', 15, 2)->default(0);
            $table->decimal('total_deduction', 15, 2)->default(0); // Total potongan absen
            $table->decimal('net_salary', 15, 2)->default(0); // Gaji bersih
            $table->integer('working_days')->default(0); // Hari kerja dalam bulan
            $table->integer('present_days')->default(0); // Hari hadir
            $table->integer('absent_days')->default(0); // Hari alpha
            $table->integer('sick_days')->default(0); // Hari sakit
            $table->integer('permission_days')->default(0); // Hari izin
            $table->enum('status', ['draft', 'finalized'])->default('draft');
            $table->timestamps();

            $table->unique(['employee_id', 'month', 'year']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salaries');
    }
};
