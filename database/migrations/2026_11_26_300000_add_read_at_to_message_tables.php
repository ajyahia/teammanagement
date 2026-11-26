<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['partner_messages', 'project_messages'] as $table) {
            Schema::table($table, function (Blueprint $t) {
                $t->timestamp('read_at')->nullable()->after('body');
            });
            // Messages that already exist count as read
            DB::table($table)->update(['read_at' => DB::raw('created_at')]);
        }
    }

    public function down(): void
    {
        foreach (['partner_messages', 'project_messages'] as $table) {
            Schema::table($table, fn(Blueprint $t) => $t->dropColumn('read_at'));
        }
    }
};
