<?php

namespace App\Http\Middleware;

use App\Models\AdminOperationLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class LogAdminOperation
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->isMethod('POST') || $request->isMethod('PUT') || $request->isMethod('PATCH') || $request->isMethod('DELETE')) {
            try {
                AdminOperationLog::create([
                    'admin_user_id' => Auth::guard('admin')->id(),
                    'action' => $request->method().' '.$request->path(),
                    'target_type' => null,
                    'description' => null,
                    'ip' => $request->ip(),
                ]);
            } catch (\Throwable $e) {
                // Audit logging must never break an admin operation.
            }
        }

        return $response;
    }
}
