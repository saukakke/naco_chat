<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([NigeriaStateSeeder::class, RankSeeder::class, PositionTypeSeeder::class, PermissionSeeder::class]);
    }
}
