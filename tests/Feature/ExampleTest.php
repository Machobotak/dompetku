<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_guests_are_redirected_from_the_home_page_to_login(): void
    {
        $this->get('/')->assertRedirect(route('login'));
    }

    public function test_authenticated_users_end_up_on_the_dashboard_from_the_home_page(): void
    {
        $this->actingAs(User::factory()->make())
            ->followingRedirects()
            ->get('/')
            ->assertOk()
            ->assertViewIs('dashboard');
    }
}
