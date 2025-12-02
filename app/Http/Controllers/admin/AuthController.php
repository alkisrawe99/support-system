<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\AdminLoginRequest;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('admin.login');
    }

    public function login(AdminLoginRequest $request)
{
    $credentials = $request->only('email','password');

    if (Auth::attempt(array_merge($credentials, ['role' => 'admin']))) {
        $request->session()->regenerate();
         return response('hellllllllllo Admin', 200);
    }

    return back()->withErrors([
        'email' => 'Invalid credentials or not an admin.'
    ])->onlyInput('email');
}
}
