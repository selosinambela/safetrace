<?php
// Pure PHP smoke tests (no Laravel runtime). Run: php tests/smoke.php
require __DIR__.'/../app/Services/Privacy.php';
require __DIR__.'/../app/Services/CaseFlow.php';
use App\Services\{Privacy,CaseFlow};
function check($condition,$name){if(!$condition)throw new RuntimeException('FAIL: '.$name);echo 'PASS: '.$name.PHP_EOL;}
$key=random_bytes(32);$p=Privacy::seal('kontak fiktif',$key,'case-a');check(Privacy::open($p,$key,'case-a')==='kontak fiktif','AES-256-GCM round trip');$blocked=false;try{Privacy::open($p,$key,'case-b');}catch(RuntimeException){$blocked=true;}check($blocked,'AAD binds ciphertext to case');$blocked=false;try{Privacy::open($p,random_bytes(32),'case-a');}catch(RuntimeException){$blocked=true;}check($blocked,'Wrong key rejected');check(CaseFlow::NEXT['received']===['verified'],'Received must be verified');check(!in_array('resolved',CaseFlow::NEXT['waiting'],true),'Waiting cannot jump to resolved');check(CaseFlow::NEXT['resolved']===[]&&CaseFlow::NEXT['closed']===[],'Terminal states');$p1=hash('sha256',str_repeat('0',64)."\n".'first');$p2=hash('sha256',$p1."\n".'second');check($p2!==hash('sha256',$p1."\n".'changed'),'Hash changes with payload');$hash=password_hash('test-passphrase',PASSWORD_ARGON2ID);check(password_verify('test-passphrase',$hash)&&!password_verify('wrong',$hash),'Argon2id verification');
