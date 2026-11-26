<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // A customer can pay the price of a copy in several payments
        Schema::create('partner_sale_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partner_sale_id')->constrained()->cascadeOnDelete();
            $table->decimal('amount', 14, 2);
            $table->date('paid_at');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Sales recorded before this table existed were fully paid
        foreach (DB::table('partner_sales')->get() as $sale) {
            DB::table('partner_sale_payments')->insert([
                'partner_sale_id' => $sale->id,
                'amount' => $sale->amount,
                'paid_at' => $sale->sold_at,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('partner_sale_payments');
    }
};
