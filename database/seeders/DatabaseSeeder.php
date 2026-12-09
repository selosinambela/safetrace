<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['received'=>1440,'verified'=>1440,'handling'=>4320,'waiting'=>2880] as $status=>$minutes) {
            DB::table('sla_rules')->insertOrIgnore(['status'=>$status,'duration_minutes'=>$minutes,'next_escalation_minutes'=>1440,'created_at'=>now(),'updated_at'=>now()]);
        }
        foreach (['pattern_threshold'=>2,'map_threshold'=>3,'pattern_notice'=>false] as $key=>$value) {
            DB::table('system_settings')->insertOrIgnore(['key'=>$key,'value'=>json_encode($value),'created_at'=>now(),'updated_at'=>now()]);
        }
        if (config('safetrace.demo') && app()->environment('local')) {
            User::firstOrCreate(
                ['email'=>'satgas@safetrace.test'],
                ['name'=>'Satgas Demo','password'=>'DemoSafeTrace!2026','role'=>User::STAFF_ROLE,'is_active'=>true]
            );
        }
    }
}
