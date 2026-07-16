<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;

class AuthController extends Controller
{
    public function login()
    {
        return view('main.auth.login');
    }

    public function register()
    {
        return view('main.auth.register');
    }
}