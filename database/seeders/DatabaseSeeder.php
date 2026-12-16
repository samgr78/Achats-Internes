<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use InvalidArgumentException;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            return;
        }

        $password = config('auth.demo_password');

        if ($password === null || $password === '') {
            return;
        }

        if (! is_string($password) || strlen($password) < 12 || strlen($password) > 72) {
            throw new InvalidArgumentException('ACHATS_DEMO_PASSWORD doit contenir entre 12 et 72 octets.');
        }

        foreach (Role::cases() as $role) {
            $user = User::firstOrNew(['email' => $role->value.'@achats.test']);

            if ($user->exists) {
                continue;
            }

            $user->fill(['name' => $role->label().' démo', 'password' => $password]);
            $user->role = $role;
            $user->save();
        }
    }
}
