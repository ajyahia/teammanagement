<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('client_wallet_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['deposit', 'deduction', 'refund']);
            $table->decimal('amount', 12, 2);
            $table->foreignId('project_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('project_cycle_id')->nullable()->constrained('project_cycles')->nullOnDelete();
            $table->foreignId('project_payment_id')->nullable()->constrained('project_payments')->nullOnDelete();
            $table->date('transaction_date');
            $table->string('description');
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::table('project_payments', function (Blueprint $table) {
            $table->boolean('from_wallet')->default(false)->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('project_payments', function (Blueprint $table) {
            $table->dropColumn('from_wallet');
        });

        Schema::dropIfExists('client_wallet_transactions');
    }
};
