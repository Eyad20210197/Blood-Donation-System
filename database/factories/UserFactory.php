<?php

namespace Database\Factories;

use App\Models\City;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected $model = User::class;

    /**
     * Define the model's default state (defaults to a Donor user).
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'role_id' => fn () => Role::firstOrCreate(['name' => Role::NAME_DONOR])->id,
            'city_id' => fn () => City::firstOrCreate(['name' => 'Cairo'])->id,
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'password' => Hash::make('Password123!'),
            'phone' => fake()->numerify('010########'),
            'national_id' => fake()->unique()->numerify('2990101#######'),
        ];
    }

    /**
     * Configure factory state for an Administrator user.
     */
    public function admin(): static
    {
        return $this->state(fn () => [
            'role_id' => Role::firstOrCreate(['name' => Role::NAME_ADMIN])->id,
            'city_id' => null,
            'national_id' => null,
        ]);
    }

    /**
     * Configure factory state for a Blood Bank Center (BBC) login user.
     */
    public function bbc(): static
    {
        return $this->state(fn () => [
            'role_id' => Role::firstOrCreate(['name' => Role::NAME_BBC])->id,
            'city_id' => null,
            'national_id' => null,
        ]);
    }
}
