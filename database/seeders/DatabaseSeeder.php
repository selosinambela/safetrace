<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;
class DatabaseSeeder extends Seeder {public function run():void {foreach(['received'=>1440,'verified'=>1440,'handling'=>4320,'waiting'=>2880] as $s=>$n)DB::table('sla_rules')->insertOrIgnore(['status'=>$s,'duration_minutes'=>$n,'next_escalation_minutes'=>1440,'created_at'=>now(),'updated_at'=>now()]);foreach(['pattern_threshold'=>2,'map_threshold'=>3,'pattern_notice'=>false] as $k=>$v)DB::table('system_settings')->insertOrIgnore(['key'=>$k,'value'=>json_encode($v),'created_at'=>now(),'updated_at'=>now()]);if(config('safetrace.demo') && app()->environment('local'))foreach(['chair'=>'Ketua Demo','officer'=>'Petugas Demo','admin'=>'Admin Demo'] as $r=>$n)User::firstOrCreate(['email'=>$r.'@safetrace.test'],['name'=>$n,'password'=>'DemoSafeTrace!2026','role'=>$r,'is_active'=>true]);}}
