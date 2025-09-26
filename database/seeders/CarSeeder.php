<?php

namespace Database\Seeders;

use App\Models\Car;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Car::factory(500)->create();
        // for($i = 0; $i <= 100 ; $i++) {
        //     Car::insert([
        //         'name'  => 'car test' ,
        //         'type'  => 'type' ,
        //         'color'  => 'color' ,
        //         'plate_number'  => '454545454',
        //         'model'  => 'Model' ,
        //         'status'  => 'Good' ,
        //         'image'  => '16969294081.jpg',
        //         'lencese_image'  => '16969294082.jpg',
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ]);
        // }

        // for($i = 100; $i <= 200 ; $i++) {
        //     Car::insert([
        //         'name'  => 'car test',
        //         'type'  => 'type',
        //         'color'  => 'color' ,
        //         'plate_number'  => '454545454',
        //         'model'  => 'Model' ,
        //         'status'  => 'Good' ,
        //         'image'  => '16969294081.jpg',
        //         'lencese_image'  => '16969294082.jpg',
        //         'created_at' => '2023-03-09 12:43:55',
        //         'updated_at' => '2023-03-09 12:43:55',
        //     ]);
        // }

        
        // for($i = 200; $i <= 300 ; $i++) {
        //     Car::insert([
        //         'name'  => 'car test' ,
        //         'type'  => 'type' ,
        //         'color'  => 'color',
        //         'plate_number'  => '454545454',
        //         'model'  => 'Model' ,
        //         'status'  => 'Good' ,
        //         'image'  => '16969294081.jpg',
        //         'lencese_image'  => '16969294082.jpg',
        //         'created_at' => '2023-07-09 3:43:55',
        //         'updated_at' => '2023-07-09 3:43:55',
        //     ]);
        // }
    }
}
