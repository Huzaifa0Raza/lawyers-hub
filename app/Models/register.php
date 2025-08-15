<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Models;

    class Register extends Model
    {

        protected $table = "register";
        protected $primarykey = "user_id";
        protected $fillable = ['name' , 'role' ,'email' , 'password' , 'c_password'];

    }