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
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();

            $table->foreignId('room_type_id')
                ->constrained('room_types')
                ->restrictOnDelete();

            $table->string('room_number')->unique();
            $table->decimal('price', 12, 2);

            $table->enum('status', [
                'available',
                'occupied',
                'maintenance',
                'unavailable',
            ])->default('available');

            $table->text('description')->nullable();

            $table->timestamps();

            $table->index(['status', 'room_type_id'], 'rooms_status_type_idx');
        });

        DB::statement('
            ALTER TABLE rooms
            ADD CONSTRAINT chk_rooms_price
            CHECK (price >= 0)
        ');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
