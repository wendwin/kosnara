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
        Schema::create('maintenances', function (Blueprint $table) {
            $table->id();

            $table->foreignId('room_id')
                ->constrained('rooms')
                ->restrictOnDelete();

            $table->foreignId('tenant_id')
                ->nullable()
                ->constrained('tenants')
                ->nullOnDelete();

            $table->string('title');
            $table->text('description');
            $table->dateTime('reported_at');

            $table->enum('status', [
                'reported',
                'processing',
                'completed',
            ])->default('reported');

            $table->decimal('cost', 12, 2)->nullable();

            $table->enum('charged_to', [
                'owner',
                'tenant',
            ])->nullable();

            $table->dateTime('completed_at')->nullable();

            $table->timestamps();

            // Index untuk laporan maintenance
            $table->index(
                ['status', 'reported_at'],
                'maintenances_status_report_idx'
            );

            // Index untuk riwayat maintenance per kamar
            $table->index(
                ['room_id', 'status'],
                'maintenances_room_status_idx'
            );
        });

        DB::statement('
            ALTER TABLE maintenances
            ADD CONSTRAINT chk_maintenances_cost
            CHECK (cost IS NULL OR cost >= 0)
        ');

        DB::statement('
            ALTER TABLE maintenances
            ADD CONSTRAINT chk_maintenances_dates
            CHECK (
                completed_at IS NULL
                OR completed_at >= reported_at
            )
        ');

        DB::statement("
            ALTER TABLE maintenances
            ADD CONSTRAINT chk_maintenances_completed
            CHECK (
                status <> 'completed'
                OR completed_at IS NOT NULL
            )
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenances');
    }
};
