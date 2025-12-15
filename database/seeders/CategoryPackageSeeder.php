<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoryPackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('category_packages')->insert([
            ['name'=>'Access', 'days_disponible'=>30, 'sku_packages'=>'ACDD', 'antenna_brand_id'=>1, 'price'=>45],
            ['name'=>'AccessPlus', 'days_disponible'=>30, 'sku_packages'=>'ACPDD', 'antenna_brand_id'=>1, 'price'=>150],
            ['name'=>'Evasion', 'days_disponible'=>30, 'sku_packages'=>'EVDD', 'antenna_brand_id'=>1, 'price'=>90],
            ['name'=>'EvasionPlus', 'days_disponible'=>30, 'sku_packages'=>'EVPDD', 'antenna_brand_id'=>1, 'price'=>200],
            ['name'=>'Tout Canal', 'days_disponible'=>30, 'sku_packages'=>'TCAGI', 'antenna_brand_id'=>1, 'price'=>400],
            // ['name'=>'operator', 'value'=>2],30/29
        ]);
    }
}
