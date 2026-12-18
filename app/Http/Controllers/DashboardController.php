<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): Response
    {
        return Inertia::render('Dashboard', [
            'budgetsUrl' => $request->user()->can('view-budgets')
                ? route('budgets.index', absolute: false)
                : null,
            'assignmentsUrl' => $request->user()->can('manage-budgets')
                ? route('service-validators.index', absolute: false)
                : null,
        ]);
    }
}
