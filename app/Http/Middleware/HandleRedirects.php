<?php

namespace App\Http\Middleware;

use App\Models\SiteRedirect;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HandleRedirects
{
    public function handle(Request $request, Closure $next): Response
    {
        try {
            $path = '/'.ltrim($request->path(), '/');
            $rule = SiteRedirect::where('from_path', $path)->where('is_active', true)->first();
            if ($rule && $rule->to_path !== $path) {
                return redirect($rule->to_path, $rule->status_code ?: 301);
            }
        } catch (\Throwable $e) {
            // Redirect rules must never break the site.
        }
        return $next($request);
    }
}
