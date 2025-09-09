<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckReader
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::guard('reader')->check()) {
            return $next($request);
        }

        return redirect()->route('login')->with('error', 'Access denied! Readers only.');
    }
}
