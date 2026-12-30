<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminAuthenticate
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::guard('admin')->check()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }
            return redirect()->route('admin.login')->with('error', 'Please sign in to continue.');
        }

        if (Auth::guard('admin')->user()->status !== 'ACTIVE') {
            Auth::guard('admin')->logout();
            return redirect()->route('admin.login')->with('error', 'This account is disabled.');
        }

        return $next($request);
    }
}
