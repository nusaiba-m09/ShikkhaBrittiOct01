<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommitteeMemberMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            // Check if user has Committee Member role or is Super Admin
            if (Auth::user()->hasRole('Committee Member') || Auth::user()->hasRole('Super Admin')) {
                return $next($request);
            }
        }

        // Redirect unauthorized users
        return redirect()->route('login')->with('error', 'Access denied. Committee Member privileges required.');
    }
}
