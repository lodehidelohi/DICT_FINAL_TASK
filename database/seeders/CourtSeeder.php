<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Court;          

class CourtSeeder extends Seeder
{
    public function run(): void
    {
        Court::insert([
            ['name' => 'Court A', 'type' => 'indoor', 'rate_per_hour' => 150.00, 'is_available' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Court B', 'type' => 'outdoor', 'rate_per_hour' => 100.00, 'is_available' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Court C', 'type' => 'indoor', 'rate_per_hour' => 200.00, 'is_available' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}