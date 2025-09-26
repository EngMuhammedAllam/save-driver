<?php

namespace Database\Seeders;

use App\Models\RiskImage;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RiskImageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    
        RiskImage::factory(3000)->create();

    }
}
