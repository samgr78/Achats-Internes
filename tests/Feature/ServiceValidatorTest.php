<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ServiceValidatorTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_an_administrator_can_assign_and_remove_a_validator_without_duplicates(): void
    {
        $this->actingAs(User::factory()->create(['role' => Role::Administrator]));
        $validator = User::factory()->create(['role' => Role::Validator]);
        $service = $this->createService('IT');
        $assignment = ['service_id' => $service, 'validator_id' => $validator->id];

        $this->post(route('service-validators.store'), $assignment)->assertRedirect(route('service-validators.index'));
        $this->post(route('service-validators.store'), $assignment)->assertRedirect(route('service-validators.index'));
        $this->assertDatabaseCount('service_validator', 1);
        $this->get(route('service-validators.index'))->assertInertia(fn (Assert $page) => $page
            ->component('ServiceValidators/Index')
            ->where('assignments.0.validator_id', $validator->id));

        $this->delete(route('service-validators.destroy'), $assignment)->assertRedirect(route('service-validators.index'));
        $this->assertDatabaseCount('service_validator', 0);
    }

    public function test_an_administrator_cannot_assign_an_inactive_account_or_a_buyer(): void
    {
        $this->actingAs(User::factory()->create(['role' => Role::Administrator]));
        $service = $this->createService('IT');
        $inactiveValidator = User::factory()->create(['role' => Role::Validator, 'is_active' => false]);
        $buyer = User::factory()->create(['role' => Role::Buyer]);

        foreach ([$inactiveValidator, $buyer] as $user) {
            $this->from(route('service-validators.index'))->post(route('service-validators.store'), [
                'service_id' => $service, 'validator_id' => $user->id,
            ])->assertSessionHasErrors('validator_id');
        }

        $this->assertDatabaseCount('service_validator', 0);
    }

    public function test_two_validators_only_see_their_own_services_and_cannot_change_assignments(): void
    {
        $firstValidator = User::factory()->create(['role' => Role::Validator]);
        $secondValidator = User::factory()->create(['role' => Role::Validator]);
        $firstService = $this->createService('IT');
        $secondService = $this->createService('LOG');
        DB::table('service_validator')->insert([
            ['service_id' => $firstService, 'validator_id' => $firstValidator->id],
            ['service_id' => $secondService, 'validator_id' => $secondValidator->id],
        ]);

        $this->actingAs($firstValidator)->get(route('budgets.index', ['service_id' => $secondService]))
            ->assertInertia(fn (Assert $page) => $page->has('budgets', 1)->where('budgets.0.code', 'IT')->where('storeUrl', null));
        $this->actingAs($secondValidator)->get(route('budgets.index'))
            ->assertInertia(fn (Assert $page) => $page->has('budgets', 1)->where('budgets.0.code', 'LOG'));

        $this->get(route('service-validators.index'))->assertForbidden();
        $this->post(route('service-validators.store'))->assertForbidden();
        $this->delete(route('service-validators.destroy'))->assertForbidden();
        $this->post(route('budgets.store'))->assertForbidden();
    }

    private function createService(string $code): int
    {
        return DB::table('services')->insertGetId(['code' => $code, 'name' => $code]);
    }
}
