<?php

namespace Database\Seeders;

use App\Models\CarBrand;
use App\Models\CarModel;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory(5)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        CarBrand::create([
            'title' => 'BMW'
        ]);
        CarBrand::create([
            'title' => 'Mercedes'
        ]);
        CarBrand::create([
            'title' => 'Audi'
        ]);

        $bmw = CarBrand::query()
            ->where('title', 'BMW')
            ->pluck('id')
            ->first();

        $merc = CarBrand::query()
            ->where('title', 'Mercedes')
            ->pluck('id')
            ->first();

        $audi = CarBrand::query()
            ->where('title', 'Audi')
            ->pluck('id')
            ->first();

        CarModel::create([
            'brand_id' => $bmw,
            'title' => 'm3'
        ]);
        CarModel::create([
            'brand_id' => $bmw,
            'title' => 'm5'
        ]);
        CarModel::create([
            'brand_id' => $bmw,
            'title' => 'm7'
        ]);

        CarModel::create([
            'brand_id' => $merc,
            'title' => 'C-class'
        ]);
        CarModel::create([
            'brand_id' => $merc,
            'title' => 'E-class'
        ]);
        CarModel::create([
            'brand_id' => $merc,
            'title' => 'S-class'
        ]);

        CarModel::create([
            'brand_id' => $audi,
            'title' => 'A4'
        ]);
        CarModel::create([
            'brand_id' => $audi,
            'title' => 'A6'
        ]);
        CarModel::create([
            'brand_id' => $audi,
            'title' => 'R8'
        ]);

    }
}
