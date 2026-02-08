<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected function redirectTo()
    {
        if (auth()->user()->role === 'admin') {
            return '/admin';
        }

        return '/interests';
    }

    public function __construct()
    {
        // Middleware moved to routes in Laravel 11
    }
}
