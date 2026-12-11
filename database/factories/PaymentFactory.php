<?php

namespace Database\Factories;

use App\Enums\PaymentStatusEnum;
use App\Models\Payment;
use App\Models\Subscription;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Payment> */
class PaymentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'subscription_id' => Subscription::factory(),
            'amount' => fake()->randomFloat(2, 500, 3000),
            'currency' => 'MAD',
            'status' => PaymentStatusEnum::Pending,
            'transaction_reference' => fake()->optional()->uuid(),
            'paid_at' => null,
        ];
    }

    public function paid(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => PaymentStatusEnum::Paid,
            'paid_at' => now(),
            'transaction_reference' => fake()->unique()->uuid(),
        ]);
    }
}
