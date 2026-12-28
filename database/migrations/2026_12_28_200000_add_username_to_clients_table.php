<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->string('username', 100)->nullable()->unique()->after('email');
        });

        // Backfill clean unique usernames for any existing clients
        $clients = DB::table('clients')->select('id', 'name', 'email')->get();
        $used = [];
        foreach ($clients as $c) {
            $base = '';
            if (!empty($c->email) && str_contains($c->email, '@')) {
                $base = Str::slug(strstr($c->email, '@', true), '_');
            }
            if ($base === '') {
                $base = Str::slug((string) $c->name, '_');
            }
            if ($base === '') {
                $base = 'client_' . $c->id;
            }

            $candidate = substr($base, 0, 80);
            $suffix = 1;
            while (in_array(strtolower($candidate), $used, true)) {
                $candidate = substr($base, 0, 75) . '_' . $c->id . ($suffix > 1 ? '_' . $suffix : '');
                $suffix++;
            }
            $used[] = strtolower($candidate);

            DB::table('clients')->where('id', $c->id)->update(['username' => $candidate]);
        }
    }

    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropColumn('username');
        });
    }
};
