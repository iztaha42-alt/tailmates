<?php

namespace Tests\Feature;

use App\Models\AdoptionRequest;
use App\Models\Animal;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Nobody can list a pet or ask to adopt one without first being registered.
 */
class GuestAccessTest extends TestCase
{
    use RefreshDatabase;

    private function makeAnimal(): Animal
    {
        $category = Category::forceCreate(['name' => 'Dogs', 'slug' => 'dogs', 'code' => 110]);
        $owner = User::factory()->create(['city' => 'Leeds', 'role' => User::ROLE_MEMBER]);

        return $owner->animals()->create([
            'category_id' => $category->id, 'name' => 'Biscuit', 'sex' => 'female', 'age_months' => 24,
            'size' => 'medium', 'city' => 'Leeds', 'fee' => 50, 'status' => 'available',
            'description' => 'A calm, friendly dog who loves long walks and naps.',
        ]);
    }

    private function listingForm(Category $category): array
    {
        return [
            'name' => 'Pepper', 'category_id' => $category->id, 'sex' => 'male', 'age_years' => 1,
            'age_extra_months' => 0, 'size' => 'small', 'city' => 'York', 'fee' => 0,
            'description' => 'A playful young dog looking for an active family.',
        ];
    }

    public function test_guest_cannot_open_the_list_a_pet_form(): void
    {
        $this->get(route('animals.create'))
            ->assertRedirect(route('register'))
            ->assertSessionHas('notice');
    }

    public function test_guest_cannot_list_a_pet(): void
    {
        $category = Category::forceCreate(['name' => 'Dogs', 'slug' => 'dogs', 'code' => 110]);

        $this->post(route('animals.store'), $this->listingForm($category))
            ->assertRedirect(route('register'));

        $this->assertSame(0, Animal::count());
    }

    public function test_guest_cannot_ask_to_adopt(): void
    {
        $animal = $this->makeAnimal();

        $this->post(route('adoption-requests.store', $animal), [
            'message' => 'I have a big garden and work from home every day.',
        ])->assertRedirect(route('register'));

        $this->assertSame(0, AdoptionRequest::count());
    }

    public function test_guest_sees_a_sign_up_prompt_instead_of_the_request_form(): void
    {
        $animal = $this->makeAnimal();

        $this->get(route('animals.show', $animal))
            ->assertOk()
            ->assertSee('Create an account to adopt')
            ->assertDontSee('Send adoption request');
    }

    public function test_after_registering_the_guest_returns_to_the_animal(): void
    {
        $animal = $this->makeAnimal();
        $this->get(route('animals.show', $animal));

        $this->post(route('register'), [
            'name' => 'Sam', 'email' => 'sam@example.test', 'city' => 'Leeds', 'role' => 'member',
            'password' => 'password123', 'password_confirmation' => 'password123',
        ])->assertRedirect(route('animals.show', $animal).'#request');

        $this->assertAuthenticated();
    }

    public function test_registered_member_can_list_and_adopt(): void
    {
        $animal = $this->makeAnimal();
        $member = User::factory()->create(['city' => 'York', 'role' => User::ROLE_MEMBER]);

        $this->actingAs($member)->post(route('animals.store'), $this->listingForm($animal->category))
            ->assertRedirect();
        $this->assertSame(1, $member->animals()->count());

        $this->actingAs($member)->post(route('adoption-requests.store', $animal), [
            'message' => 'I have a big garden and work from home every day.',
        ])->assertRedirect();
        $this->assertSame(1, AdoptionRequest::where('user_id', $member->id)->count());
    }
}
