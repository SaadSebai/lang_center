<?php

namespace Database\Seeders;

use App\Enums\RoleEnum;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'role' => RoleEnum::Admin,
        ]);

        User::factory()->create([
            'name' => 'Test Client',
            'email' => 'test@example.com',
            'role' => RoleEnum::Client,
        ]);

        User::factory(10)->create();
    }
}
