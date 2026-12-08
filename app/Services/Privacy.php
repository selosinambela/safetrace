<?php
namespace App\Services;
use Illuminate\Support\Facades\DB;
class Privacy {
 public static function key(string $name):string {$key=base64_decode((string)config('safetrace.'.$name),true);if($key===false||strlen($key)!==32)throw new \RuntimeException('Invalid application key configuration');return $key;}
 public static function seal(string $plain,string $key,string $aad):array{$nonce=random_bytes(12);$cipher=openssl_encrypt($plain,'aes-256-gcm',$key,OPENSSL_RAW_DATA,$nonce,$tag,$aad,16);if($cipher===false)throw new \RuntimeException('Encryption failed');return [base64_encode($cipher),base64_encode($nonce),base64_encode($tag)];}
 public static function open(array $parts,string $key,string $aad):string{$v=openssl_decrypt(base64_decode($parts[0]),'aes-256-gcm',$key,OPENSSL_RAW_DATA,base64_decode($parts[1]),base64_decode($parts[2]),$aad);if($v===false)throw new \RuntimeException('Authentication failed');return $v;}
 public function storeContact(string $id,string $contact):void{$dek=random_bytes(32);[$cipher,$nonce,$tag]=self::seal($contact,$dek,$id);DB::table('case_contacts')->insert(['case_id'=>$id,'ciphertext'=>$cipher,'nonce'=>$nonce,'auth_tag'=>$tag,'wrapped_key'=>json_encode(self::seal($dek,self::key('contact_key'),$id)),'key_version'=>'v1','created_at'=>now(),'updated_at'=>now()]);}
 public function readContact(object $c):string{abort_unless($c->consented_at && !$c->revoked_at,403);$dek=self::open(json_decode($c->wrapped_key,true),self::key('contact_key'),$c->case_id);return self::open([$c->ciphertext,$c->nonce,$c->auth_tag],$dek,$c->case_id);}
 public static function setting(string $key,mixed $fallback):mixed{$v=DB::table('system_settings')->where('key',$key)->value('value');return $v===null?$fallback:json_decode($v,true);}
}
