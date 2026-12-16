<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class SessionAccessTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_an_active_user_can_sign_in_and_sign_out(): void
    {
        $password = Str::random(24);
        $user = User::factory()->create(['password' => $password, 'role' => Role::Requester]);

        $this->post(route('login.store'), ['email' => $user->email, 'password' => $password])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);

        $this->get(route('dashboard'))->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard')
            ->where('account.role', 'Demandeur')
            ->where('budgetsUrl', null));

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_a_failed_sign_in_clears_the_previous_accounts_session(): void
    {
        $previousUser = User::factory()->create();
        $nextUser = User::factory()->create(['password' => Str::random(24)]);
        $this->actingAs($previousUser);

        $this->from(route('login'))->post(route('login.store'), [
            'email' => $nextUser->email,
            'password' => Str::random(24),
        ])->assertRedirect(route('login'))
            ->assertSessionHasErrors('email')
            ->assertSessionMissing('_old_input.password');

        $this->assertGuest();
    }

    public function test_an_inactive_account_cannot_sign_in(): void
    {
        $password = Str::random(24);
        $user = User::factory()->create(['is_active' => false, 'password' => $password]);

        $this->from(route('login'))->post(route('login.store'), ['email' => $user->email, 'password' => $password])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_a_disabled_sessions_next_private_request_requires_sign_in(): void
    {
        $this->actingAs(User::factory()->create(['is_active' => false]));

        $this->get(route('budgets.index'))->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_budget_routes_require_authentication_and_the_administrator_role(): void
    {
        $this->get(route('budgets.index'))->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create(['role' => Role::Validator]));

        $this->get(route('budgets.index'))->assertForbidden();
        $this->post(route('budgets.store'))->assertForbidden();
    }

    public function test_demo_seeding_creates_one_hashed_account_per_role_without_resetting_passwords(): void
    {
        $demoPassword = Str::random(24);
        config(['auth.demo_password' => $demoPassword]);

        $this->seed(DatabaseSeeder::class);
        config(['auth.demo_password' => Str::random(24)]);
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('users', 4);
        foreach (Role::cases() as $role) {
            $user = User::where('email', $role->value.'@achats.test')->firstOrFail();
            $this->assertSame($role, $user->role);
            $this->assertTrue($user->is_active);
            $this->assertTrue(Hash::check($demoPassword, $user->password));
        }
    }
}
