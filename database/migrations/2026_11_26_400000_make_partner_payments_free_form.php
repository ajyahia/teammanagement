<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Partners pay any amount at any time: no schedule, no due dates, no pending rows. */
    public function up(): void
    {
        DB::table('partner_installments')->where('status', '!=', 'paid')->delete();
        DB::table('partner_installments')->whereNull('paid_at')->update(['paid_at' => DB::raw('due_date')]);

        Schema::table('partner_installments', function (Blueprint $table) {
            $table->date('due_date')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('partner_installments', function (Blueprint $table) {
            $table->date('due_date')->nullable(false)->change();
        });
    }
};
