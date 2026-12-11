<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $subjects = Subject::query()->get();
        $teachers = Teacher::query()->get();

        if ($subjects->isEmpty() || $teachers->isEmpty()) {
            $subjects = Subject::factory(5)->create();
            $teachers = Teacher::factory(5)->create();
        }

        foreach (range(1, 15) as $index) {
            Course::factory()->create([
                'subject_id' => $subjects->random()->id,
                'teacher_id' => $teachers->random()->id,
                'title' => fake()->unique()->sentence(3),
            ]);
        }
    }
}
