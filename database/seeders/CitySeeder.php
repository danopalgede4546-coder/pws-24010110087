<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $province = Province::where('code', 'JABAR')->firstOrFail();

        $cities = [
            ['32.71', 'Kota Bogor'],
            ['32.72', 'Kota Sukabumi'],
            ['32.73', 'Kota Bandung'],
            ['32.77', 'Kota Cimahi'],
        ];

        foreach ($cities as [$code, $name]) {
            City::create([
                'province_id' => $province->id,
                'code' => $code,
                'name' => $name,
            ]);
        }
    }
}