<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        $tanahLaut = City::where('code', '63.01')->firstOrFail();
        $banjar = City::where('code', '63.03')->firstOrFail();
        $banjarmasin = City::where('code', '63.71')->firstOrFail();
        $banjarbaru = City::where('code', '63.72')->firstOrFail();

        District::create([
            'city_id' => $tanahLaut->id,
            'code' => '63.01.03',
            'name' => 'Pelaihari',
        ]);

        District::create([
            'city_id' => $tanahLaut->id,
            'code' => '63.01.10',
            'name' => 'Bajuin',
        ]);

        District::create([
            'city_id' => $banjar->id,
            'code' => '63.03.01',
            'name' => 'Aluh Aluh',
        ]);

        District::create([
            'city_id' => $banjar->id,
            'code' => '63.03.05',
            'name' => 'Martapura',
        ]);

        District::create([
            'city_id' => $banjarmasin->id,
            'code' => '63.71.01',
            'name' => 'Banjarmasin Selatan',
        ]);

        District::create([
            'city_id' => $banjarmasin->id,
            'code' => '63.71.05',
            'name' => 'Banjarmasin Tengah',
        ]);

        District::create([
            'city_id' => $banjarbaru->id,
            'code' => '63.72.04',
            'name' => 'Banjarbaru Utara',
        ]);

        District::create([
            'city_id' => $banjarbaru->id,
            'code' => '63.72.05',
            'name' => 'Banjarbaru Selatan',
        ]);
    }
}