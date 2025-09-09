<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        // default web guard ব্যবহার করে login
        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // role অনুযায়ী redirect
            if ($user->role == 'admin') {
                return redirect()->route('admin.dashboard');
            } elseif ($user->role == 'creator') {
                return redirect()->route('creator.dashboard');
            } else {
                return redirect()->route('reader.posts.index');
            }
        }

        return back()->withErrors(['email' => 'Credentials do not match our records.']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        return redirect('/login');
    }
}
