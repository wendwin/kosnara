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
        Schema::create('rentals', function (Blueprint $table) {
            $table->id();

            $table->foreignId('tenant_id')
                ->constrained('tenants')
                ->restrictOnDelete();

            $table->foreignId('room_id')
                ->constrained('rooms')
                ->restrictOnDelete();

            $table->date('start_date');
            $table->date('end_date');
            $table->date('actual_end_date')->nullable();

            $table->decimal('price', 12, 2);

            $table->enum('status', [
                'active',
                'completed',
                'cancelled',
            ])->default('active');

            $table->text('notes')->nullable();

            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();

            // Generated columns untuk rental aktif
            $table->unsignedBigInteger('active_room_id')
                ->nullable()
                ->storedAs("CASE WHEN status = 'active' THEN room_id ELSE NULL END");

            $table->unsignedBigInteger('active_tenant_id')
                ->nullable()
                ->storedAs("CASE WHEN status = 'active' THEN tenant_id ELSE NULL END");

            // Unique constraints
            $table->unique('active_room_id', 'rentals_active_room_unique');
            $table->unique('active_tenant_id', 'rentals_active_tenant_unique');

            // Composite indexes
            $table->index(['tenant_id', 'status'], 'rentals_tenant_status_idx');
            $table->index(['room_id', 'status'], 'rentals_room_status_idx');
            $table->index(['status', 'end_date'], 'rentals_status_end_idx');
        });

        DB::statement('
            ALTER TABLE rentals
            ADD CONSTRAINT chk_rentals_price
            CHECK (price >= 0)
        ');

        DB::statement('
            ALTER TABLE rentals
            ADD CONSTRAINT chk_rentals_dates
            CHECK (end_date > start_date)
        ');

        DB::statement('
            ALTER TABLE rentals
            ADD CONSTRAINT chk_rentals_actual_end
            CHECK (
                actual_end_date IS NULL
                OR actual_end_date >= start_date
            )
        ');

        DB::statement("
            ALTER TABLE rentals
            ADD CONSTRAINT chk_rentals_completed
            CHECK (
                status <> 'completed'
                OR actual_end_date IS NOT NULL
            )
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rentals');
    }
};
