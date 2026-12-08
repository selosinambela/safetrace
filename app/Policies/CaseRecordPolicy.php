<?php
namespace App\Policies;
use App\Models\{User,CaseRecord};
class CaseRecordPolicy {public function view(User $u,CaseRecord $c):bool{return $u->is_active && ($u->role==='chair'||($u->role==='officer' && (int)$c->assigned_to===$u->id));} public function assign(User $u,CaseRecord $c):bool{return $u->is_active&&$u->role==='chair';} public function update(User $u,CaseRecord $c):bool{return $this->view($u,$c);} }
