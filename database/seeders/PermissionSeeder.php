<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['members.view','members.create','members.update','members.suspend','members.deactivate','members.import','members.correct.review','ranks.promote.request','ranks.promote.approve','transfers.request','transfers.approve','positions.assign','announcements.create','attendance.manage','reports.view','settings.manage','roles.manage'] as $name) {
            DB::table('permissions')->updateOrInsert(['name'=>$name], ['description'=>str_replace('.',' ',$name),'created_at'=>now(),'updated_at'=>now()]);
        }
    }
}
