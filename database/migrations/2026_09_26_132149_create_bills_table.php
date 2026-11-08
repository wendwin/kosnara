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
        Schema::create('bills', function (Blueprint $table) {
            $table->id();

            $table->foreignId('rental_id')
                ->constrained('rentals')
                ->restrictOnDelete();

            $table->date('period_start');
            $table->date('period_end');
            $table->date('due_date');

            $table->decimal('amount', 12, 2);
            $table->decimal('late_fee', 12, 2)->default(0);

            $table->enum('status', [
                'unpaid',
                'partial',
                'paid',
                'overdue',
            ])->default('unpaid');

            $table->timestamps();

            // Unique constraint
            $table->unique(
                ['rental_id', 'period_start'],
                'bills_rental_period_unique'
            );

            // Composite index
            $table->index(
                ['status', 'due_date'],
                'bills_status_due_idx'
            );
        });

        DB::statement('
            ALTER TABLE bills
            ADD CONSTRAINT chk_bills_amount
            CHECK (amount > 0)
        ');

        DB::statement('
            ALTER TABLE bills
            ADD CONSTRAINT chk_bills_late_fee
            CHECK (late_fee >= 0)
        ');

        DB::statement('
            ALTER TABLE bills
            ADD CONSTRAINT chk_bills_period
            CHECK (period_end > period_start)
        ');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bills');
    }
};
