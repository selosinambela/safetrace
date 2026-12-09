<?php
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
return Application::configure(basePath: dirname(__DIR__))
 ->withRouting(web: __DIR__.'/../routes/web.php', commands: __DIR__.'/../routes/console.php')
 ->withMiddleware(function(Middleware $middleware){
    $middleware->web(append: [\App\Http\Middleware\PrivacyHeaders::class]);
    $middleware->redirectGuestsTo('/staff/login');
    $middleware->trimStrings(except: ['passphrase','password']);
 })
 ->withExceptions(function(Exceptions $exceptions){
    $exceptions->dontFlash(['password','password_confirmation','passphrase','tracking','narrative','contact','subject_name','unit','message','reason','evidence','category','area','incident_time','incident_context','public_update']);
    $exceptions->dontReport([\Throwable::class]); // no exception payloads in this privacy-first demo; production needs redacted monitoring
 })->create();
