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
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->unique()
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('nik', 16)->unique();
            $table->string('phone', 20);

            $table->enum('gender', [
                'male',
                'female',
            ]);

            $table->string('birth_place');
            $table->date('birth_date');
            $table->text('address');
            $table->string('occupation');
            $table->string('emergency_contact_name');
            $table->string('emergency_contact_phone', 20);
            $table->string('identity_document')->nullable();

            $table->timestamps();
        });

        DB::statement("
            ALTER TABLE tenants
            ADD CONSTRAINT chk_tenants_nik
            CHECK (nik REGEXP '^[0-9]{16}$')
        ");

        DB::statement("
            ALTER TABLE tenants
            ADD CONSTRAINT chk_tenants_phone
            CHECK (phone REGEXP '^[0-9]{10,15}$')
        ");

        DB::statement("
            ALTER TABLE tenants
            ADD CONSTRAINT chk_tenants_emergency_phone
            CHECK (emergency_contact_phone REGEXP '^[0-9]{10,15}$')
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
};
