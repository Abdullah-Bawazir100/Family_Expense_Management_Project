<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class FatherMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Allow all users for non-delete methods
        if ($request->method() !== 'DELETE') {
            return $next($request);
        }

        // السماح فقط للأب بحذف
        if (Auth::check() && Auth::user()->role === 'father') {
            return $next($request);
        }

        abort(403, 'Only father can delete expenses.');
    }
}
