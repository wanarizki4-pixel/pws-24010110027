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

        District::updateOrCreate(
            ['code' => '74.01.01'],
            [
                'city_id' => $city->id,
                'name' => 'Wundulako'
            ]
        );

        District::updateOrCreate(
            ['code' => '74.01.04'],
            [
                'city_id' => $city->id,
                'name' => 'Kolaka'
            ]
        );

        // Kecamatan Kabupaten Konawe
        $city = City::where('code', '74.02')->firstOrFail();

        District::updateOrCreate(
            ['code' => '74.02.01'],
            [
                'city_id' => $city->id,
                'name' => 'Lambuya'
            ]
        );

        District::updateOrCreate(
            ['code' => '74.02.02'],
            [
                'city_id' => $city->id,
                'name' => 'Unaaha'
            ]
        );

        // Kecamatan Kota Kendari
        $city = City::where('code', '74.71')->firstOrFail();

        District::updateOrCreate(
            ['code' => '74.71.01'],
            [
                'city_id' => $city->id,
                'name' => 'Mandonga'
            ]
        );

        District::updateOrCreate(
            ['code' => '74.71.02'],
            [
                'city_id' => $city->id,
                'name' => 'Kendari'
            ]
        );

        // Kecamatan Kota Bau Bau
        $city = City::where('code', '74.72')->firstOrFail();

        District::updateOrCreate(
            ['code' => '74.72.01'],
            [
                'city_id' => $city->id,
                'name' => 'Betoambari'
            ]
        );

        District::updateOrCreate(
            ['code' => '74.72.02'],
            [
                'city_id' => $city->id,
                'name' => 'Wolio'
            ]
        );
    }
}
