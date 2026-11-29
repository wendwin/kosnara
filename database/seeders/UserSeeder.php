<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $owner = Role::where('name', 'owner')->first();
        $admin = Role::where('name', 'admin')->first();
        $penghuni = Role::where('name', 'penghuni')->first();

        User::factory()->create([
            'name' => 'Owner Kostify',
            'email' => 'owner@kostify.test',
            'role_id' => $owner->id,
        ]);

        User::factory()->create([
            'name' => 'Admin Kostify',
            'email' => 'admin@kostify.test',
            'role_id' => $admin->id,
        ]);

        User::factory()->create([
            'name' => 'Penghuni Test',
            'email' => 'penghuni@kostify.test',
            'role_id' => $penghuni->id,
        ]);
    }
}
