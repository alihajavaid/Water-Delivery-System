<?php

namespace App\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureDriver
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check() || !auth()->user()->isDriver()) {
            return redirect()->route('login');
        }

        return $next($request);
    }
}
