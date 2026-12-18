<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class CheckUserType
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        // Check if the authenticated user's type is 'user'
        if (Auth::check() && Auth::user()->type === 'user') {
            // Redirect to the dashboard
            return redirect('/dashboard');
        }

        // Proceed with the request
        return $next($request);
    }
}
