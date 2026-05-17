<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Index pada tabel attendances
        Schema::table('attendances', function (Blueprint $table) {
            $table->index(['employee_id', 'date']);
            $table->index(['date', 'status']);
            $table->index('status');
        });

        // Index pada tabel bonuses
        Schema::table('bonuses', function (Blueprint $table) {
            $table->index(['employee_id', 'date']);
            $table->index('type');
        });

        // Index pada tabel salaries
        Schema::table('salaries', function (Blueprint $table) {
            $table->index(['month', 'year']);
            $table->index('status');
        });

        // Index pada tabel employees
        Schema::table('employees', function (Blueprint $table) {
            $table->index('status');
            $table->index('department');
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropIndex(['employee_id', 'date']);
            $table->dropIndex(['date', 'status']);
            $table->dropIndex(['status']);
        });

        Schema::table('bonuses', function (Blueprint $table) {
            $table->dropIndex(['employee_id', 'date']);
            $table->dropIndex(['type']);
        });

        Schema::table('salaries', function (Blueprint $table) {
            $table->dropIndex(['month', 'year']);
            $table->dropIndex(['status']);
        });

        Schema::table('employees', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['department']);
        });
    }
};
