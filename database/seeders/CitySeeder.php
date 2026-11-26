<?php

namespace Database\Seeders;

use App\Models\City;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    /**
     * Seed default cities for initial development and demonstration.
     */
    public function run(): void
    {
        $cities = [
            'Cairo',
            'Giza',
            'Alexandria',
            'Mansoura',
            'Assiut',
        ];

        foreach ($cities as $cityName) {
            City::firstOrCreate(['name' => $cityName]);
        }
    }
}
