<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AntennaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('antenna_brands')->insert([
            ['name'=>'Canal Plus', 'sku_antennas'=>'canal_61a0'],
            // ['name'=>'operator', 'value'=>2],
        ]);
    }
}
