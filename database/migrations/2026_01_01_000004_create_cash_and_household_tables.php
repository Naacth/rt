<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('households', function (Blueprint $table) {
            $table->id();
            $table->string('block', 20)->index();
            $table->string('house_number', 20);
            $table->string('head_name');
            $table->string('phone', 30)->nullable();
            $table->string('occupancy_status', 20)->default('menetap')->index();
            $table->unsignedInteger('family_members')->default(1);
            $table->date('move_in_date')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['block', 'house_number']);
        });

        Schema::create('tenancies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('household_id')->constrained('households')->cascadeOnDelete();
            $table->string('tenant_name');
            $table->string('tenant_phone', 30)->nullable();
            $table->string('owner_name');
            $table->string('owner_phone', 30)->nullable();
            $table->date('start_date');
            $table->date('end_date')->nullable()->index();
            $table->string('status', 20)->default('active')->index();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('cash_categories', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20)->index();
            $table->string('name');
            $table->boolean('is_iuran')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('fee_rates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('cash_categories')->cascadeOnDelete();
            $table->bigInteger('amount');
            $table->string('occupancy_status', 20)->nullable()->index();
            $table->date('effective_from');
            $table->date('effective_to')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('household_id')->constrained('households')->cascadeOnDelete();
            $table->foreignId('fee_rate_id')->constrained('fee_rates')->restrictOnDelete();
            $table->string('period', 7)->index();
            $table->bigInteger('amount');
            $table->bigInteger('paid_amount')->default(0);
            $table->string('status', 20)->default('unpaid')->index();
            $table->date('due_date');
            $table->timestamps();

            $table->unique(['household_id', 'fee_rate_id', 'period']);
        });

        Schema::create('cash_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20)->index();
            $table->foreignId('category_id')->constrained('cash_categories')->restrictOnDelete();
            $table->foreignId('household_id')->nullable()->constrained('households')->nullOnDelete();
            $table->foreignId('invoice_id')->nullable()->constrained('invoices')->nullOnDelete();
            $table->bigInteger('amount');
            $table->date('trx_date')->index();
            $table->string('method', 30)->default('tunai');
            $table->string('recipient')->nullable();
            $table->text('description')->nullable();
            $table->string('receipt_path')->nullable();
            $table->string('status', 20)->default('approved')->index();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('reversed_of_id')->nullable()->constrained('cash_transactions')->nullOnDelete();
            $table->string('period', 7)->index();
            $table->timestamps();
        });

        Schema::create('cash_periods', function (Blueprint $table) {
            $table->id();
            $table->string('period', 7)->unique();
            $table->bigInteger('opening_balance')->default(0);
            $table->bigInteger('closing_balance')->nullable();
            $table->timestamp('locked_at')->nullable();
            $table->foreignId('locked_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cash_periods');
        Schema::dropIfExists('cash_transactions');
        Schema::dropIfExists('invoices');
        Schema::dropIfExists('fee_rates');
        Schema::dropIfExists('cash_categories');
        Schema::dropIfExists('tenancies');
        Schema::dropIfExists('households');
    }
};

