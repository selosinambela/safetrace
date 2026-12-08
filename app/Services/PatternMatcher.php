<?php
namespace App\Services;
use Illuminate\Support\Facades\DB;
class PatternMatcher {
 public static function normalize(string $s):string{return preg_replace('/[^\p{L}\p{N}]/u','',mb_strtolower(trim($s),'UTF-8'))??'';}
 public function register(string $case,string $name,string $unit):void{ $n=self::normalize($name);$u=self::normalize($unit);if($n===''||$u==='')return;DB::table('case_identifiers')->insertOrIgnore(['case_id'=>$case,'kind'=>'name_unit','key_version'=>'v1','digest'=>hash_hmac('sha256',$n."\0".$u,Privacy::key('pattern_key'))]);}
 public function refresh():void{DB::transaction(function(){DB::table('system_settings')->where('key','pattern_threshold')->lockForUpdate()->first();$threshold=max(2,(int)Privacy::setting('pattern_threshold',2));$groups=DB::table('case_identifiers')->select('digest')->where('kind','name_unit')->where('key_version','v1')->groupBy('digest')->havingRaw('COUNT(DISTINCT case_id) >= ?',[$threshold])->pluck('digest');$ids=DB::table('case_identifiers')->where('kind','name_unit')->where('key_version','v1')->whereIn('digest',$groups)->pluck('case_id')->unique();foreach(DB::table('cases')->select('id','recurring_pattern','priority')->get() as $c){$match=$ids->contains($c->id);if((bool)$c->recurring_pattern!==$match){DB::table('cases')->where('id',$c->id)->update(['recurring_pattern'=>$match,'priority'=>$c->priority==='emergency'?'emergency':($match?'high':'normal')]);CaseFlow::audit($c->id,null,'pattern.changed',['flag'=>$match],'system');}}});}
}
