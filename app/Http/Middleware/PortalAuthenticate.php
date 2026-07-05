<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class PortalAuthenticate
{
    public function handle(Request $request, Closure $next)
    {
        if (!session()->has('portal_auth')) {
            return redirect('/portal/login')->with('error', 'Please login first.');
        }

        return $next($request);
    }
}
