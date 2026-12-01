<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();

            $table->foreignId('maintenance_id')
                ->nullable()
                ->constrained('maintenances')
                ->restrictOnDelete();

            $table->string('category');
            $table->decimal('amount', 12, 2);
            $table->date('expense_date');
            $table->text('description')->nullable();
            $table->string('proof')->nullable();

            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();

            // Index untuk laporan keuangan berdasarkan tanggal
            $table->index(
                'expense_date',
                'expenses_date_idx'
            );

            // Index untuk laporan berdasarkan kategori dan tanggal
            $table->index(
                ['category', 'expense_date'],
                'expenses_category_date_idx'
            );
        });

        DB::statement('
            ALTER TABLE expenses
            ADD CONSTRAINT chk_expenses_amount
            CHECK (amount > 0)
        ');
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
