<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreServiceBudgetRequest;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class BudgetController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();
        $canManage = $user->can('manage-budgets');

        $budgets = DB::table('services')
            ->leftJoin('envelopes', 'services.id', '=', 'envelopes.service_id')
            ->when(! $canManage, fn ($query) => $query->whereIn('services.id', DB::table('service_validator')
                ->where('validator_id', $user->id)
                ->select('service_id')))
            ->orderBy('services.name')
            ->orderByDesc('envelopes.starts_on')
            ->get([
                'services.id as service_id',
                'services.code',
                'services.name',
                'envelopes.id as envelope_id',
                'envelopes.starts_on',
                'envelopes.ends_on',
                'envelopes.limit_cents',
                'envelopes.reserved_cents',
            ]);

        return Inertia::render('Budgets/Index', [
            'budgets' => $budgets,
            'storeUrl' => $canManage ? route('budgets.store', absolute: false) : null,
            'notice' => $request->session()->get('budget_notice'),
        ]);
    }

    public function store(StoreServiceBudgetRequest $request): RedirectResponse
    {
        $data = $request->validated();
        [$euros, $cents] = array_pad(explode('.', $data['amount'], 2), 2, '');
        $limitCents = (int) $euros * 100 + (int) str_pad($cents, 2, '0');

        try {
            DB::transaction(function () use ($data, $limitCents): void {
                $now = now();
                $serviceId = DB::table('services')->insertGetId([
                    'code' => $data['code'],
                    'name' => $data['name'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                DB::table('envelopes')->insert([
                    'service_id' => $serviceId,
                    'starts_on' => $data['starts_on'],
                    'ends_on' => $data['ends_on'],
                    'limit_cents' => $limitCents,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            });
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages([
                'name' => 'Un service utilise déjà ce nom ou ce code.',
            ]);
        }

        return to_route('budgets.index')->with('budget_notice', 'Le service et son enveloppe ont été enregistrés.');
    }
}
