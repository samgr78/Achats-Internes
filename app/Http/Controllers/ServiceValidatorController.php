<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class ServiceValidatorController extends Controller
{
    public function index(Request $request): Response
    {
        return Inertia::render('ServiceValidators/Index', [
            'services' => DB::table('services')->orderBy('name')->get(['id', 'name']),
            'validators' => DB::table('users')
                ->where('role', Role::Validator->value)
                ->where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'first_name', 'name', 'email']),
            'assignments' => DB::table('service_validator')
                ->join('services', 'services.id', '=', 'service_validator.service_id')
                ->join('users', 'users.id', '=', 'service_validator.validator_id')
                ->orderBy('services.name')
                ->orderBy('users.name')
                ->get(['service_id', 'validator_id', 'services.name as service', 'users.first_name', 'users.name as validator']),
            'storeUrl' => route('service-validators.store', absolute: false),
            'destroyUrl' => route('service-validators.destroy', absolute: false),
            'notice' => $request->session()->get('assignment_notice'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $assignment = $request->validate([
            'service_id' => ['bail', 'required', 'integer', Rule::exists('services', 'id')],
            'validator_id' => ['bail', 'required', 'integer', Rule::exists('users', 'id')
                ->where('role', Role::Validator->value)->where('is_active', true)],
        ], [
            'service_id.exists' => 'Sélectionne un service existant.',
            'validator_id.exists' => 'Sélectionne un valideur actif.',
        ]);

        DB::table('service_validator')->upsert([$assignment], ['service_id', 'validator_id'], ['validator_id']);

        return to_route('service-validators.index')->with('assignment_notice', 'Affectation enregistrée.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $assignment = $request->validate([
            'service_id' => ['required', 'integer'],
            'validator_id' => ['required', 'integer'],
        ]);

        DB::table('service_validator')->where($assignment)->delete();

        return to_route('service-validators.index')->with('assignment_notice', 'Affectation retirée.');
    }
}
