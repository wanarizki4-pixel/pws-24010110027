<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Province;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $province = Province::where('code', 'SULTRA')->firstOrFail();

        City::updateOrCreate(
            ['code' => '74.01'],
            [
                'province_id' => $province->id,
                'name' => 'Kabupaten Kolaka'
            ]
        );

        City::updateOrCreate(
            ['code' => '74.02'],
            [
                'province_id' => $province->id,
                'name' => 'Kabupaten Konawe'
            ]
        );

        City::updateOrCreate(
            ['code' => '74.71'],
            [
                'province_id' => $province->id,
                'name' => 'Kota Kendari'
            ]
        );

        City::updateOrCreate(
            ['code' => '74.72'],
            [
                'province_id' => $province->id,
                'name' => 'Kota Bau Bau'
            ]
        );
    }
}
