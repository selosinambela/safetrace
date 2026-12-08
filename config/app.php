<?php
return ['name'=>env('APP_NAME','SafeTrace'),'env'=>env('APP_ENV','production'),'debug'=>false,'url'=>env('APP_URL','http://localhost:8000'),'timezone'=>'UTC','locale'=>'en','fallback_locale'=>'en','faker_locale'=>'en_US','cipher'=>'AES-256-CBC','key'=>env('APP_KEY'),'previous_keys'=>array_filter(explode(',',(string)env('APP_PREVIOUS_KEYS',''))),'maintenance'=>['driver'=>'file']];
