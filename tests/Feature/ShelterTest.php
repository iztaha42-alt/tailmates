<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShelterTest extends TestCase
{
    use RefreshDatabase;

    private function shelter(): User
    {
        $user = User::factory()->create(['role' => User::ROLE_SHELTER, 'city' => 'Austin', 'name' => 'Second Chance Rescue']);
        $user->shelterProfile()->create(['name' => 'Second Chance Rescue', 'kind' => 'rescue', 'city' => 'Austin', 'about' => 'Foster-based rescue.']);
        $category = Category::forceCreate(['name' => 'Dogs', 'slug' => 'dogs', 'code' => 110]);
        $user->animals()->create([
            'category_id' => $category->id, 'name' => 'Atlas', 'sex' => 'male', 'age_months' => 60, 'size' => 'large',
            'city' => 'Austin', 'fee' => 0, 'status' => 'available', 'description' => 'Retired racer, calm and gentle at home.',
        ]);

        return $user;
    }

    public function test_anyone_can_join_as_a_shelter(): void
    {
        $this->post(route('register'), [
            'name' => 'Paws Haven', 'email' => 'hello@pawshaven.test', 'city' => 'Chicago', 'role' => 'shelter',
            'password' => 'password123', 'password_confirmation' => 'password123',
        ])->assertRedirect(route('shelter-profile.edit'));

        $this->assertTrue(User::sole()->isShelter());
    }

    public function test_directory_and_profile_show_the_shelter_and_its_animals(): void
    {
        $profile = $this->shelter()->shelterProfile;

        $this->get(route('shelters.index'))->assertOk()->assertSee('Second Chance Rescue');
        $this->get(route('shelters.show', $profile))->assertOk()->assertSee('Foster-based rescue.')->assertSee('Atlas');
    }

    public function test_a_shelter_edits_its_own_profile(): void
    {
        $user = $this->shelter();

        $this->actingAs($user)->put(route('shelter-profile.update'), [
            'name' => 'Second Chance Rescue', 'kind' => 'rescue', 'city' => 'Austin', 'website' => 'https://example.test',
        ])->assertRedirect(route('shelter-profile.edit'));

        $this->assertSame('https://example.test', $user->shelterProfile->fresh()->website);
    }

    public function test_only_shelter_accounts_have_a_shelter_profile(): void
    {
        $member = User::factory()->create(['role' => User::ROLE_MEMBER]);

        $this->actingAs($member)->get(route('shelter-profile.edit'))->assertForbidden();
        $this->actingAs($member)->put(route('shelter-profile.update'), ['name' => 'X', 'kind' => 'shelter', 'city' => 'Y'])->assertForbidden();
    }
}
