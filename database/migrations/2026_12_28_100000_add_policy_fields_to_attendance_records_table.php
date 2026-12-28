<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendance_records', function (Blueprint $table) {
            $table->boolean('is_late')->default(false)->after('no_deduction');
            $table->decimal('overtime_hours', 5, 2)->default(0)->after('is_late');
            $table->boolean('holiday_work')->default(false)->after('overtime_hours');
        });
    }

    public function down(): void
    {
        Schema::table('attendance_records', function (Blueprint $table) {
            $table->dropColumn(['is_late', 'overtime_hours', 'holiday_work']);
        });
    }
};
