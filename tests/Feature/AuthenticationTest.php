<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_and_signs_in_user(): void
    {
        $password = 'SecureDemo!2026';

        $this->post(route('register.store'), [
            'username' => 'newmember',
            'email' => 'newmember@example.test',
            'password' => $password,
            'password_confirmation' => $password,
        ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('projects.index'));

        $user = User::where('username', 'newmember')->sole();

        $this->assertSame('newmember@example.test', $user->email);
        $this->assertNotSame($password, $user->password);
        $this->assertTrue(Hash::check($password, $user->password));

        // Reload authentication from the session.
        $this->app['auth']->forgetGuards();
        $this->assertAuthenticatedAs($user);
    }

    public function test_incorrect_password_does_not_sign_in_user(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('SecureDemo!2026'),
        ]);

        $this->from(route('login'))
            ->post(route('login.store'), [
                'username' => $user->username,
                'password' => 'WrongDemo!2026',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('username');

        $this->app['auth']->forgetGuards();
        $this->assertGuest();
    }

    public function test_login_logout_and_protected_creation(): void
    {
        $password = 'SecureDemo!2026';

        $user = User::factory()->create([
            'password' => Hash::make($password),
        ]);

        $this->post(route('login.store'), [
            'username' => $user->username,
            'password' => $password,
        ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('projects.index'));

        $this->app['auth']->forgetGuards();
        $this->assertAuthenticatedAs($user);

        $this->get(route('projects.create'))->assertOk();

        $this->post(route('logout'))
            ->assertRedirect(route('projects.index'));

        $this->app['auth']->forgetGuards();
        $this->assertGuest();

        $this->get(route('projects.create'))
            ->assertRedirect(route('login'));

        $this->post(route('projects.store'), [
            'title' => 'Blocked project',
            'start_date' => '2026-12-08',
            'end_date' => '2026-12-20',
            'short_description' => 'Authentication test.',
            'phase' => 'design',
        ])->assertRedirect(route('login'));

        $this->assertDatabaseCount('projects', 0);
    }
}
