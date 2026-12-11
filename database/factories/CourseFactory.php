<?php

namespace Database\Factories;

use App\Enums\SubjectStatusEnum;
use App\Models\Course;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Course> */
class CourseFactory extends Factory
{
    public function definition(): array
    {
        return [
            'subject_id' => Subject::factory(),
            'teacher_id' => Teacher::factory(),
            'title' => fake()->sentence(3),
            'description' => fake()->optional()->paragraph(),
            'monthly_price' => fake()->randomFloat(2, 500, 3000),
            'status' => SubjectStatusEnum::Active,
        ];
    }
}
