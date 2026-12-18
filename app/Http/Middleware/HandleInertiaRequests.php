<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'account' => function () use ($request): ?array {
                $user = $request->user();

                if ($user === null) {
                    return null;
                }

                return [
                    'name' => trim($user->first_name.' '.$user->name),
                    'role' => $user->role->label(),
                    'dashboardUrl' => route('dashboard', absolute: false),
                    'logoutUrl' => route('logout', absolute: false),
                ];
            },
        ];
    }
}
