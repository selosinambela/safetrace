<?php
namespace App\Jobs;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Services\Escalation;
class CheckSla implements ShouldQueue {use Queueable;public function handle(Escalation $service):void{$service->run();}}
