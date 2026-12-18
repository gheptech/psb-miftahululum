<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class CheckAdminAccess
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
        // Check if the authenticated user's type is 'adminSystem' or 'adminPsb'
        if (Auth::check() && (Auth::user()->type === 'adminSystem' || Auth::user()->type === 'adminPsb')) {
            // Proceed with the request
            return $next($request);
        }

        // Redirect to the dashboard if the user is not adminSystem or adminPsb
        return redirect('/dashboard');
    }
}
