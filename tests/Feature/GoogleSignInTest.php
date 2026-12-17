<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as GoogleUser;
use Tests\TestCase;

/** "Sign in with Google", with Google itself replaced by a fake profile. */
class GoogleSignInTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.google.client_id' => 'test-id', 'services.google.client_secret' => 'test-secret']);
    }

    private function fakeGoogle(string $id = 'g-123', string $email = 'sam@gmail.test'): void
    {
        $google = (new GoogleUser)->map(['id' => $id, 'name' => 'Sam Rivera', 'email' => $email, 'avatar' => 'https://example.test/a.png']);
        Socialite::shouldReceive('driver->redirectUrl->user')->andReturn($google);
    }

    public function test_the_button_sends_visitors_to_google(): void
    {
        $this->get(route('google.redirect'))->assertRedirectContains('accounts.google.com');
    }

    public function test_without_keys_google_sign_in_explains_instead_of_failing(): void
    {
        config(['services.google.client_id' => null]);

        $this->get(route('google.redirect'))->assertRedirect(route('login'))->assertSessionHas('error');
    }

    public function test_first_time_visitor_chooses_a_role_before_the_account_exists(): void
    {
        $this->fakeGoogle();

        $this->get(route('google.callback'))->assertRedirect(route('google.finish'));
        $this->assertGuest();
        $this->assertSame(0, User::count());

        $this->get(route('google.finish'))->assertOk()->assertSee('sam@gmail.test');

        $this->post(route('google.store'), ['name' => 'Sam Rivera', 'city' => 'Austin', 'role' => 'shelter'])
            ->assertRedirect(route('shelter-profile.edit'));

        $user = User::sole();
        $this->assertAuthenticatedAs($user);
        $this->assertSame('g-123', $user->google_id);
        $this->assertSame('shelter', $user->role);
        $this->assertNull($user->password);
        $this->assertNotNull($user->email_verified_at);
    }

    public function test_returning_google_user_is_signed_in_straight_away(): void
    {
        $user = User::factory()->create(['google_id' => 'g-123']);
        $this->fakeGoogle();

        $this->get(route('google.callback'))->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_google_links_to_an_existing_email_account(): void
    {
        $user = User::factory()->create(['email' => 'sam@gmail.test']);
        $this->fakeGoogle();

        $this->get(route('google.callback'))->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->assertSame('g-123', $user->fresh()->google_id);
    }

    public function test_after_google_sign_up_the_guest_returns_to_the_page_they_wanted(): void
    {
        $this->get(route('animals.create'));  // stopped: sent to register, intended URL saved
        $this->fakeGoogle();
        $this->get(route('google.callback'));

        $this->post(route('google.store'), ['name' => 'Sam', 'city' => 'Austin', 'role' => 'member'])
            ->assertRedirect(route('animals.create'));
    }

    public function test_the_finish_step_cannot_be_used_without_a_google_profile(): void
    {
        $this->post(route('google.store'), ['name' => 'X', 'city' => 'Y', 'role' => 'member'])->assertRedirect(route('register'));
        $this->assertSame(0, User::count());
    }

    public function test_a_google_account_cannot_be_used_with_the_password_form(): void
    {
        User::factory()->create(['email' => 'sam@gmail.test', 'password' => null, 'google_id' => 'g-1']);

        $this->post(route('login'), ['email' => 'sam@gmail.test', 'password' => ''])->assertSessionHasErrors('password');
        $this->assertGuest();
    }
}
