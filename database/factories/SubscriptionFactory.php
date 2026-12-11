<?php

namespace Database\Factories;

use App\Enums\SubscriptionStatusEnum;
use App\Models\Course;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Subscription> */
class SubscriptionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'course_id' => Course::factory(),
            'status' => SubscriptionStatusEnum::Pending,
            'starts_at' => now(),
            'current_period_start' => null,
            'current_period_end' => null,
            'cancelled_at' => null,
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => SubscriptionStatusEnum::Active,
            'starts_at' => now()->subMonth(),
            'current_period_start' => now()->subWeek(),
            'current_period_end' => now()->addMonth(),
        ]);
    }
}
