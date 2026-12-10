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

        City::create([
            'province_id' => $province->id,
            'code' => '74.01',
            'name' => 'Kabupaten Kolaka'
        ]);

        City::create([
            'province_id' => $province->id,
            'code' => '74.02',
            'name' => 'Kabupaten Konawe'
        ]);

        City::create([
            'province_id' => $province->id,
            'code' => '74.71',
            'name' => 'Kota Kendari'
        ]);

        City::create([
            'province_id' => $province->id,
            'code' => '74.72',
            'name' => 'Kota Bau Bau'
        ]);
    }
}
