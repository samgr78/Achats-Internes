<?php

namespace Tests\Feature;

use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class BudgetSchemaTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_budget_envelope_starts_with_no_reserved_amount(): void
    {
        $serviceId = $this->createService();

        $envelopeId = DB::table('envelopes')->insertGetId($this->envelopeData($serviceId));

        $this->assertDatabaseHas('envelopes', [
            'id' => $envelopeId,
            'service_id' => $serviceId,
            'limit_cents' => 100_000,
            'reserved_cents' => 0,
        ]);
    }

    public function test_two_services_cannot_have_the_same_name(): void
    {
        $this->createService();

        $this->expectException(UniqueConstraintViolationException::class);

        DB::table('services')->insert(['code' => 'IT-2', 'name' => 'Informatique']);
    }

    public function test_a_service_cannot_have_two_envelopes_starting_on_the_same_date(): void
    {
        $serviceId = $this->createService();
        $envelope = $this->envelopeData($serviceId);
        DB::table('envelopes')->insert($envelope);

        $this->expectException(UniqueConstraintViolationException::class);

        DB::table('envelopes')->insert($envelope);
    }

    public function test_a_service_with_an_envelope_cannot_be_deleted(): void
    {
        $serviceId = $this->createService();
        DB::table('envelopes')->insert($this->envelopeData($serviceId));

        $this->expectException(QueryException::class);

        DB::table('services')->where('id', $serviceId)->delete();
    }

    private function createService(): int
    {
        return DB::table('services')->insertGetId(['code' => 'IT', 'name' => 'Informatique']);
    }

    /**
     * @return array{service_id: int, starts_on: string, ends_on: string, limit_cents: int}
     */
    private function envelopeData(int $serviceId): array
    {
        return [
            'service_id' => $serviceId,
            'starts_on' => '2027-01-01',
            'ends_on' => '2027-12-31',
            'limit_cents' => 100_000,
        ];
    }
}
