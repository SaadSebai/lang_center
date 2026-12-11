<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Seeder;

class SubscriptionSeeder extends Seeder
{
    public function run(): void
    {
        $courses = Course::query()->get();
        $clients = User::query()->where('role', 'client')->get();

        foreach ($clients as $client) {
            foreach ($courses->random(min(2, $courses->count())) as $course) {
                Subscription::factory()->active()->create([
                    'user_id' => $client->id,
                    'course_id' => $course->id,
                ]);
            }
        }
    }
}
