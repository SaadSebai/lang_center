<?php

namespace Tests\Feature;

use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class HomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_can_view_the_welcome_page_and_available_subjects(): void
    {
        $subject = Subject::factory()->create([
            'name' => 'French',
            'description' => 'Build confidence in French.',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Welcome')
                ->where('auth.user', null)
                ->has('subjects', 1)
                ->where('subjects.0.id', $subject->id)
                ->where('subjects.0.courses_count', 0),
            );
    }

    public function test_authenticated_users_can_view_the_same_welcome_page(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('home'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Welcome')
                ->where('auth.user.id', $user->id),
            );
    }
}
