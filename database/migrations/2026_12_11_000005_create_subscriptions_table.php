<?php

use App\Enums\SubscriptionStatusEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->index()->constrained()->restrictOnDelete();
            $table->foreignId('course_id')->index()->constrained()->restrictOnDelete();
            $table->string('status')->default(SubscriptionStatusEnum::Pending->value)->index();
            $table->dateTime('starts_at')->nullable()->index();
            $table->dateTime('current_period_start')->nullable();
            $table->dateTime('current_period_end')->nullable()->index();
            $table->dateTime('cancelled_at')->nullable();
            $table->unsignedBigInteger('active_course_id')
                ->nullable()
                ->storedAs("case when status = 'active' then course_id else null end");
            $table->timestamps();

            $table->unique(['user_id', 'active_course_id'], 'subscriptions_one_active_per_course');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
