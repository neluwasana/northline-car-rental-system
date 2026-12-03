<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use LogicException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $name = config('services.admin.name');
        $email = config('services.admin.email');
        $password = config('services.admin.password');

        if (
            blank($name)
            || blank($email)
            || blank($password)
            || filter_var($email, FILTER_VALIDATE_EMAIL) === false
            || mb_strlen($password) < 8
        ) {
            throw new LogicException('Set ADMIN_NAME, a valid ADMIN_EMAIL, and an ADMIN_PASSWORD of at least 8 characters in .env before creating the admin account.');
        }

        $existingUser = User::query()->where('email', $email)->first();

        if ($existingUser !== null) {
            if (! $existingUser->is_admin) {
                throw new LogicException('The configured admin email already belongs to a non-admin account. Choose a different ADMIN_EMAIL.');
            }

            $this->command?->info('The configured administrator account already exists; no changes were made.');

            return;
        }

        $admin = new User([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ]);
        $admin->is_admin = true;
        $admin->save();

        $this->command?->info('Administrator account created.');
    }
}
