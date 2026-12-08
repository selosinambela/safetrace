<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
class PrivacyHeaders {public function handle(Request $request,Closure $next){$response=$next($request);foreach(['Cache-Control'=>'no-store, private','Referrer-Policy'=>'no-referrer','X-Content-Type-Options'=>'nosniff','X-Frame-Options'=>'DENY','Permissions-Policy'=>'geolocation=(), camera=(), microphone=()','Content-Security-Policy'=>"default-src 'self'; script-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; connect-src 'self'; object-src 'none'; frame-ancestors 'none'; base-uri 'self'; form-action 'self'"] as $k=>$v)$response->headers->set($k,$v);return $response;}}
