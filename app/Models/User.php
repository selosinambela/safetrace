<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
class User extends Authenticatable {protected $fillable=['name','email','password','role','is_active']; protected $hidden=['password','remember_token']; protected function casts():array{return ['is_active'=>'boolean','password'=>'hashed'];}}
