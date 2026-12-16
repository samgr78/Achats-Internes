<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class BudgetPageTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_a_service_and_its_budget_are_visible_after_saving(): void
    {
        $this->actingAs(User::factory()->create(['role' => Role::Administrator]));

        $this->post(route('budgets.store'), $this->serviceData())
            ->assertRedirect(route('budgets.index'));

        $this->get(route('budgets.index'))->assertInertia(fn (Assert $page) => $page
            ->component('Budgets/Index')
            ->has('budgets', 1)
            ->where('budgets.0.code', 'LOG')
            ->where('budgets.0.name', 'Logistique')
            ->where('budgets.0.limit_cents', 50_010)
            ->where('budgets.0.reserved_cents', 0)
        );
    }

    public function test_invalid_amount_or_inverted_period_leaves_no_service(): void
    {
        $this->actingAs(User::factory()->create(['role' => Role::Administrator]));

        $data = array_replace($this->serviceData(), ['amount' => '0,001', 'ends_on' => '2026-12-31']);

        $this->from(route('budgets.index'))->post(route('budgets.store'), $data)
            ->assertRedirect(route('budgets.index'))
            ->assertSessionHasErrors(['amount', 'ends_on']);

        $this->assertDatabaseCount('services', 0);
        $this->assertDatabaseCount('envelopes', 0);
    }

    public function test_a_duplicate_service_code_keeps_the_existing_service(): void
    {
        $this->actingAs(User::factory()->create(['role' => Role::Administrator]));
        DB::table('services')->insert(['code' => 'LOG', 'name' => 'Un autre service']);

        $this->from(route('budgets.index'))->post(route('budgets.store'), $this->serviceData())
            ->assertRedirect(route('budgets.index'))
            ->assertSessionHasErrors('code');

        $this->assertDatabaseCount('services', 1);
        $this->assertDatabaseCount('envelopes', 0);
    }

    /**
     * @return array{code: string, name: string, amount: string, starts_on: string, ends_on: string}
     */
    private function serviceData(): array
    {
        return [
            'code' => 'log',
            'name' => 'Logistique',
            'amount' => '500,10',
            'starts_on' => '2027-01-01',
            'ends_on' => '2027-12-31',
        ];
    }
}
