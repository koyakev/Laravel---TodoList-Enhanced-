<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;


class User extends Authenticatable
{
    protected $fillable = ['name', 'email', 'department_id', 'position', 'password', 'level', 'status'];

    public static function store($request) {
        User::create($request);
    }

    public static function retrieve_user($email) {
        $user = User::where('email', $email)->first();

        return $user;
    }
}
