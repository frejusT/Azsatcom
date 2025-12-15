<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\AntennaSeeder;
use Database\Seeders\CategoryPackageSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();
        $this->call(RoleSeeder::class);
        $this->call(AntennaSeeder::class);
        $this->call(CategoryPackageSeeder::class);
        
        // Client::factory(10)->create();
        User::factory(1)->create();
    }
}
