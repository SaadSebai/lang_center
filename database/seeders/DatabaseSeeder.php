<?php

namespace Database\Seeders;

use App\Enums\RoleEnum;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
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

        $this->call([
            SubjectSeeder::class,
            TeacherSeeder::class,
            CourseSeeder::class,
            SubscriptionSeeder::class,
            PaymentSeeder::class,
            CourseSessionSeeder::class,
        ]);
    }
}
