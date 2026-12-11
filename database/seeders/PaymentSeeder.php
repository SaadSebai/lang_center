<?php

namespace Database\Seeders;

use App\Models\Payment;
use App\Models\Subscription;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
    public function run(): void
    {
        Subscription::query()->with('course')->get()->each(function (Subscription $subscription): void {
            Payment::factory()->paid()->create([
                'subscription_id' => $subscription->id,
                'amount' => $subscription->course->monthly_price,
            ]);
        });
    }
}
