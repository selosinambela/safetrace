<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class CaseRecord extends Model {protected $table='cases';public $incrementing=false;protected $keyType='string';protected $guarded=[];protected $hidden=['tracking_digest','passphrase_hash','report_ciphertext'];protected function casts():array{return ['recurring_pattern'=>'boolean','sla_due_at'=>'datetime','status_entered_at'=>'datetime'];}}
