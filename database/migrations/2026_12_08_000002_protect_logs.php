<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
 public function up():void {foreach(['audit_logs','evidence_logs','case_transitions','case_escalations'] as $table){foreach(['UPDATE','DELETE'] as $op){$name=$table.'_no_'.strtolower($op);DB::unprepared("CREATE TRIGGER $name BEFORE $op ON $table FOR EACH ROW SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Append only'");}}}
 public function down():void {foreach(['audit_logs','evidence_logs','case_transitions','case_escalations'] as $table){foreach(['update','delete'] as $op)DB::unprepared('DROP TRIGGER IF EXISTS '.$table.'_no_'.$op);}}
};
