<?php
namespace App\Services;
use App\Models\CaseRecord;
use Illuminate\Support\Facades\{DB,Crypt};
use Illuminate\Validation\ValidationException;
class CaseFlow {
 const LABELS=['received'=>'Diterima','verified'=>'Diverifikasi','handling'=>'Ditangani','waiting'=>'Menunggu Pelapor','resolved'=>'Selesai','closed'=>'Ditutup'];
 const NEXT=['received'=>['verified'],'verified'=>['handling','closed'],'handling'=>['waiting','resolved','closed'],'waiting'=>['handling'],'resolved'=>[],'closed'=>[]];
 public static function due(string $status){$rule=DB::table('sla_rules')->where('status',$status)->first();return $rule?now()->addMinutes($rule->duration_minutes):null;}
 public static function audit(?string $id,?int $staff,string $action,array $context=[],string $actor='staff'):void{DB::table('audit_logs')->insert(['case_id'=>$id,'staff_id'=>$staff,'actor_kind'=>$actor,'action'=>$action,'safe_context'=>json_encode($context),'created_at'=>now()]);}
 public function transition(CaseRecord $case,int $staff,string $to,string $reason):void{DB::transaction(function()use($case,$staff,$to,$reason){$c=CaseRecord::lockForUpdate()->findOrFail($case->id); $user=\App\Models\User::findOrFail($staff);abort_unless((new \App\Policies\CaseRecordPolicy)->update($user,$c),403);if(!in_array($to,self::NEXT[$c->status]??[],true))throw ValidationException::withMessages(['status'=>'Perubahan status tidak diizinkan.']);if(in_array($to,['resolved','closed','waiting'])&&trim($reason)==='')throw ValidationException::withMessages(['reason'=>'Alasan wajib diisi.']);$v=$c->state_version+1;DB::table('case_transitions')->insert(['case_id'=>$c->id,'staff_id'=>$staff,'from_status'=>$c->status,'to_status'=>$to,'state_version'=>$v,'reason_ciphertext'=>$reason!==''?Crypt::encryptString($reason):null,'created_at'=>now()]);$c->update(['status'=>$to,'state_version'=>$v,'status_entered_at'=>now(),'sla_due_at'=>self::due($to),'escalation_level'=>0]);self::audit($c->id,$staff,'case.transition',['to'=>$to]);});}
}
