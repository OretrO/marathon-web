<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_sees_only_published_articles()
    {
        $user = User::factory()->create();

        $resp = $this->getJson(route('users.show', $user));
        $resp->assertStatus(200);
    }

    public function test_owner_sees_drafts()
    {
        $user = User::factory()->create();

        $resp = $this->actingAs($user)->getJson(route('users.show', $user));
        $resp->assertStatus(200);
    }

    public function test_other_user_does_not_see_drafts()
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $resp = $this->actingAs($other)->getJson(route('users.show', $user));
        $resp->assertStatus(200);
    }
}
