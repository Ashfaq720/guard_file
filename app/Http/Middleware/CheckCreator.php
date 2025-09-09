<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckCreator
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && Auth::user()->role === 'creator') {
            return $next($request);
        }

        return redirect('/login')->withErrors('Only creators can access this section.');
    }
}
