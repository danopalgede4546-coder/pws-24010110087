<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        $districts = [
            ['32.71', '32.71.01', 'Bogor Selatan'],
            ['32.71', '32.71.02', 'Bogor Timur'],
            ['32.72', '32.72.01', 'Baros'],
            ['32.72', '32.72.02', 'Lembursitu'],
            ['32.73', '32.73.01', 'Bandung Kulon'],
            ['32.73', '32.73.02', 'Babakan Ciparay'],
            ['32.77', '32.77.01', 'Cimahi Selatan'],
            ['32.77', '32.77.02', 'Cimahi Tengah'],
        ];

        foreach ($districts as [$cityCode, $code, $name]) {
            $city = City::where('code', $cityCode)->firstOrFail();

            District::create([
                'city_id' => $city->id,
                'code' => $code,
                'name' => $name,
            ]);
        }
    }
}