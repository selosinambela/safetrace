<?php
return ['driver'=>'file','lifetime'=>20,'expire_on_close'=>true,'encrypt'=>true,'files'=>storage_path('framework/sessions'),'lottery'=>[2,100],'cookie'=>'safetrace_session','path'=>'/','domain'=>null,'secure'=>env('SESSION_SECURE_COOKIE',false),'http_only'=>true,'same_site'=>'strict','partitioned'=>false];
