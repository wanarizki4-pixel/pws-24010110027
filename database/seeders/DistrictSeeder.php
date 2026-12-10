<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kecamatan Kabupaten Kolaka
        $city = City::where('code', '74.01')->firstOrFail();

        District::create([
            'city_id' => $city->id,
            'code' => '74.01.01',
            'name' => 'Wundulako'
        ]);

        District::create([
            'city_id' => $city->id,
            'code' => '74.01.04',
            'name' => 'Kolaka'
        ]);

        // Kecamatan Kabupaten Konawe
        $city = City::where('code', '74.02')->firstOrFail();

        District::create([
            'city_id' => $city->id,
            'code' => '74.02.01',
            'name' => 'Lambuya'
        ]);

        District::create([
            'city_id' => $city->id,
            'code' => '74.02.02',
            'name' => 'Unaaha'
        ]);

        // Kecamatan Kota Kendari
        $city = City::where('code', '74.71')->firstOrFail();

        District::create([
            'city_id' => $city->id,
            'code' => '74.71.01',
            'name' => 'Mandonga'
        ]);

        District::create([
            'city_id' => $city->id,
            'code' => '74.71.02',
            'name' => 'Kendari'
        ]);

        // Kecamatan Kota Bau Bau
        $city = City::where('code', '74.72')->firstOrFail();

        District::create([
            'city_id' => $city->id,
            'code' => '74.72.01',
            'name' => 'Betoambari'
        ]);

        District::create([
            'city_id' => $city->id,
            'code' => '74.72.02',
            'name' => 'Wolio'
        ]);
    }
}
