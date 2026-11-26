<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // The partner himself, with a login for his own portal
        Schema::create('partners', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone')->nullable();
            $table->string('username')->unique();
            $table->string('password');
            $table->rememberToken();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // A product (e.g. "Nizam") shared between us and a partner
        Schema::create('partner_projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partner_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->decimal('company_percent', 5, 2)->default(70);
            $table->decimal('partner_percent', 5, 2)->default(30);
            $table->decimal('agreed_amount', 14, 2)->default(0); // what the partner pays for his share
            $table->decimal('company_charity_percent', 5, 2)->default(0); // of our share of sales
            $table->decimal('partner_charity_percent', 5, 2)->default(0); // of the partner's share of sales
            $table->longText('contract_text')->nullable();
            $table->date('start_date')->nullable();
            $table->timestamps();
        });

        // Installments the partner pays for his share
        Schema::create('partner_installments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partner_project_id')->constrained()->cascadeOnDelete();
            $table->decimal('amount', 14, 2);
            $table->date('due_date');
            $table->date('paid_at')->nullable();
            $table->string('status')->default('pending'); // pending, paid
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Copies of the product we sell (Nizam, Nizam Plus, mobile app, ...)
        Schema::create('partner_sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partner_project_id')->constrained()->cascadeOnDelete();
            $table->string('edition');
            $table->string('customer_name')->nullable();
            $table->decimal('amount', 14, 2);
            $table->date('sold_at');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Conversation between us and the partner, inside the project
        Schema::create('partner_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partner_project_id')->constrained()->cascadeOnDelete();
            $table->string('sender'); // admin, partner
            $table->text('body');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('partner_messages');
        Schema::dropIfExists('partner_sales');
        Schema::dropIfExists('partner_installments');
        Schema::dropIfExists('partner_projects');
        Schema::dropIfExists('partners');
    }
};
