<?php

namespace Database\Seeders;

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
        $this->call([
            UserSeeder::class,
            SubjectSeeder::class,
            TeacherSeeder::class,
            CourseSeeder::class,
            SubscriptionSeeder::class,
            PaymentSeeder::class,
            CourseSessionSeeder::class,
        ]);
    }
}
