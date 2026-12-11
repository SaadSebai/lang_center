<?php

namespace Database\Factories;

use App\Enums\CourseSessionStatusEnum;
use App\Enums\RoleEnum;
use App\Models\Course;
use App\Models\CourseSession;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<CourseSession> */
class CourseSessionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'course_id' => Course::factory(),
            'created_by' => User::factory()->state(['role' => RoleEnum::Admin]),
            'zoom_meeting_id' => fake()->optional()->numerify('##########'),
            'zoom_join_url' => fake()->optional()->url(),
            'zoom_start_url' => fake()->optional()->url(),
            'starts_at' => fake()->dateTimeBetween('-1 month', '+1 month'),
            'duration' => fake()->randomElement([45, 60, 90]),
            'status' => CourseSessionStatusEnum::Scheduled,
        ];
    }
}
