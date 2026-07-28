<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
{
    // ইউজার যদি লগইন করা থাকে এবং তার রোল যদি 'admin' হয়
    if (auth()->check() && auth()->user()->role === 'admin') {
        return $next($request);
    }

    // অ্যাডমিন না হলে হোম পেজে রিডাইরেক্ট করে দেওয়া হবে
    return redirect('/')->with('error', 'You do not have admin access.');
}
}
