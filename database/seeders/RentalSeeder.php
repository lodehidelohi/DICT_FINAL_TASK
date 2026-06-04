<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Rental;
class RentalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Rental::insert([
            ['player_id' => 1, 'court_id' => 1, 'rental_start' => '2025-06-04 08:00:00', 'rental_end' => '2025-06-04 10:00:00', 'total_cost' => 300.00, 'status' => 'done', 'created_at' => now(), 'updated_at' => now()],
            ['player_id' => 2, 'court_id' => 2, 'rental_start' => '2025-06-04 09:00:00', 'rental_end' => '2025-06-04 11:00:00', 'total_cost' => 200.00, 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['player_id' => 3, 'court_id' => 3, 'rental_start' => '2025-06-04 13:00:00', 'rental_end' => '2025-06-04 15:00:00', 'total_cost' => 400.00, 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
