<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
class User extends Authenticatable {public const STAFF_ROLE = 'satgas'; protected $fillable=['name','email','password','role','is_active']; protected $hidden=['password','remember_token']; protected function casts():array{return ['is_active'=>'boolean','password'=>'hashed'];}}
