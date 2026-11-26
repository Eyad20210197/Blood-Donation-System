<?php

namespace Database\Seeders;

use App\Models\DonationType;
use Illuminate\Database\Seeder;

class DonationTypeSeeder extends Seeder
{
    /**
     * Seed standard donation types with minimum intervals and medical precautions.
     */
    public function run(): void
    {
        $types = [
            [
                'name' => 'Whole Blood',
                'minimum_gap_days' => 56,
                'medical_precautions' => 'Eat an iron-rich meal, drink plenty of water before donating, get at least 6 hours of sleep, and avoid heavy lifting for 24 hours after donation.',
            ],
            [
                'name' => 'Platelets',
                'minimum_gap_days' => 14,
                'medical_precautions' => 'Avoid aspirin or aspirin-containing medications for at least 48 hours prior to platelet donation, and stay well hydrated.',
            ],
            [
                'name' => 'Plasma',
                'minimum_gap_days' => 28,
                'medical_precautions' => 'Drink extra fluids 24 hours before donating, eat a low-fat protein meal prior to your appointment, and rest for 15 minutes afterward.',
            ],
        ];

        foreach ($types as $typeData) {
            DonationType::firstOrCreate(
                ['name' => $typeData['name']],
                [
                    'minimum_gap_days' => $typeData['minimum_gap_days'],
                    'medical_precautions' => $typeData['medical_precautions'],
                ]
            );
        }
    }
}
