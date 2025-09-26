<?php

namespace Database\Seeders;

use App\Models\Risk;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RiskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Risk::factory()->count(500)->create();
    }
}
