<?php

namespace Database\Seeders;

use App\Models\Auditorium;
use Illuminate\Database\Seeder;

class AuditoriumSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        Auditorium::create([
            'name' => 'Chalakudy Community Hall',
            'description' => 'A spacious hall near the town center, perfect for local events.',
            'location' => 'Main Road, Chalakudy',
            'capacity' => 250,
            'latitude' => 5151.51,
            'district' => 'malappuram',
            'longitude' => 2121.1,
            'dining_capacity' => 40,
            'price_per_hour' => 800.00,
            'is_approved' => false, // Set to false to test approval flow
            'status' => 'active',
        ]);
    }
}
