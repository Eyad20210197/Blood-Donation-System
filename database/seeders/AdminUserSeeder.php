<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Seed the initial administrator account using environment variables.
     *
     * Security Note:
     * Never hardcodes a password in source code. Requires INITIAL_ADMIN_PASSWORD
     * to be set in the environment (.env) before seeding.
     */
    public function run(): void
    {
        $adminRole = Role::firstOrCreate(['name' => Role::NAME_ADMIN]);

        $email = (string) config('seeding.initial_admin.email');
        $password = config('seeding.initial_admin.password');
        $name = (string) config('seeding.initial_admin.name', 'System Administrator');
        $phone = (string) config('seeding.initial_admin.phone', '01000000000');

        if (empty($email) || empty($password)) {
            $this->command?->warn(
                'Skipping AdminUserSeeder: set INITIAL_ADMIN_EMAIL and INITIAL_ADMIN_PASSWORD in .env to create the initial admin account.'
            );

            return;
        }

        $admin = User::where('email', $email)->first() ?? new User();
        $admin->role_id = $adminRole->id;
        $admin->city_id = null;
        $admin->name = $name;
        $admin->email = $email;
        $admin->password = Hash::make((string) $password);
        $admin->phone = $phone;
        $admin->national_id = null;
        $admin->save();
    }
}
