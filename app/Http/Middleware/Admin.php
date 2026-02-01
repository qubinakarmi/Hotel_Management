<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // <-- import Auth

class Admin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        // If user is not logged in
        if (!Auth::check()) {
            return redirect()->route('login'); // redirect to login
        }

        // If logged in but not admin
        if (Auth::user()->role !== 'admin') {
            abort(403, 'You do not have admin access.');
        }

        return $next($request);
    }
}
