<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EmployeeMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
     public function handle(Request $request, Closure $next): Response
{
    // ইউজার যদি লগইন করা থাকে এবং তার রোল যদি 'employee' হয়
    if (auth()->check() && auth()->user()->role === 'employee') {
        return $next($request);
    }

    return redirect('/')->with('error', 'You do not have employee access.');
}
}
