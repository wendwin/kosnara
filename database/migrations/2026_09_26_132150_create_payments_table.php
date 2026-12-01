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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('bill_id')
                ->constrained('bills')
                ->restrictOnDelete();

            $table->foreignId('submitted_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->decimal('amount', 12, 2);
            $table->date('payment_date');

            $table->enum('payment_method', [
                'cash',
                'bank_transfer',
            ]);

            $table->enum('payment_type', [
                'dp',
                'rent',
            ])->default('rent');

            $table->string('proof')->nullable();

            $table->enum('status', [
                'pending',
                'verified',
                'rejected',
            ])->default('pending');

            $table->foreignId('verified_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamp('verified_at')->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();

            // Index untuk pembayaran per tagihan
            $table->index(
                ['bill_id', 'status'],
                'payments_bill_status_idx'
            );

            // Index untuk antrean verifikasi
            $table->index(
                ['status', 'created_at'],
                'payments_status_created_idx'
            );
        });

        DB::statement('
            ALTER TABLE payments
            ADD CONSTRAINT chk_payments_amount
            CHECK (amount > 0)
        ');

        DB::statement("
            ALTER TABLE payments
            ADD CONSTRAINT chk_payments_verification
            CHECK (
                status <> 'verified'
                OR (
                    verified_by IS NOT NULL
                    AND verified_at IS NOT NULL
                )
            )
        ");
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
