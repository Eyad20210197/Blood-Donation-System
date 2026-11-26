<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Seed the three approved system roles: admin, donor, and bbc.
     */
    public function run(): void
    {
        $roles = [
            Role::NAME_ADMIN,
            Role::NAME_DONOR,
            Role::NAME_BBC,
        ];

        foreach ($roles as $roleName) {
            Role::firstOrCreate(['name' => $roleName]);
        }
    }
}
