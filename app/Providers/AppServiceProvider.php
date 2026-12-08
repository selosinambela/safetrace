<?php
namespace App\Providers;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\{Gate,RateLimiter};
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
class AppServiceProvider extends ServiceProvider {public function boot():void {Gate::policy(\App\Models\CaseRecord::class,\App\Policies\CaseRecordPolicy::class);RateLimiter::for('public-write',fn(Request $r)=>[Limit::perMinute(8)->by('session:'.$r->session()->token()),Limit::perMinute(180)->by('public-global')]);RateLimiter::for('login',fn(Request $r)=>[Limit::perMinute(5)->by('session:'.$r->session()->token()),Limit::perMinute(120)->by('login-global')]);}}
