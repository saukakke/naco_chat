<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PositionTypeSeeder extends Seeder
{
    public function run(): void
    {
        $names = ['Super Admin','National Commander','State Commander','LGA Commander','Ward Commander','Unit Commander','Secretary','Public Relations Officer','Treasurer','National Recruitment Committee'];
        foreach ($names as $name) DB::table('position_types')->updateOrInsert(['name'=>$name], ['code'=>Str::upper(Str::slug($name,'_')),'is_national'=>in_array($name,['Super Admin','National Commander','National Recruitment Committee']),'created_at'=>now(),'updated_at'=>now()]);
    }
}
