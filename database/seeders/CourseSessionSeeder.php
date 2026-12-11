<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\CourseSession;
use App\Models\User;
use Illuminate\Database\Seeder;

class CourseSessionSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('role', 'admin')->first();

        foreach (Course::query()->get() as $course) {
            foreach (range(1, 2) as $sessionNumber) {
                CourseSession::factory()->create([
                    'course_id' => $course->id,
                    'created_by' => $admin->id,
                    'starts_at' => now()->addDays($sessionNumber * 7),
                ]);
            }
        }
    }
}
