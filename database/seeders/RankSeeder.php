<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RankSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Recruit','Private','Lance Corporal','Corporal','Sergeant','Staff Sergeant','Warrant Officer','Second Lieutenant','Lieutenant','Captain','Major','Lieutenant Colonel','Colonel','Brigadier General','Major General'] as $i => $name) {
            DB::table('ranks')->updateOrInsert(['level'=>$i+1], ['name'=>$name,'created_at'=>now(),'updated_at'=>now()]);
        }
    }
}
