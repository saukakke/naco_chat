<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NigeriaStateSeeder extends Seeder
{
    public function run(): void
    {
        $states = ['Abia'=>'AB','Adamawa'=>'AD','Akwa Ibom'=>'AK','Anambra'=>'AN','Bauchi'=>'BA','Bayelsa'=>'BY','Benue'=>'BE','Borno'=>'BO','Cross River'=>'CR','Delta'=>'DE','Ebonyi'=>'EB','Edo'=>'ED','Ekiti'=>'EK','Enugu'=>'EN','Gombe'=>'GO','Imo'=>'IM','Jigawa'=>'JI','Kaduna'=>'KD','Kano'=>'KN','Katsina'=>'KT','Kebbi'=>'KE','Kogi'=>'KO','Kwara'=>'KW','Lagos'=>'LA','Nasarawa'=>'NA','Niger'=>'NI','Ogun'=>'OG','Ondo'=>'ON','Osun'=>'OS','Oyo'=>'OY','Plateau'=>'PL','Rivers'=>'RI','Sokoto'=>'SO','Taraba'=>'TA','Yobe'=>'YO','Zamfara'=>'ZA','Federal Capital Territory'=>'FC'];
        foreach ($states as $name => $code) DB::table('states')->updateOrInsert(['code'=>$code], ['name'=>$name,'is_fct'=>$code==='FC','created_at'=>now(),'updated_at'=>now()]);
    }
}
