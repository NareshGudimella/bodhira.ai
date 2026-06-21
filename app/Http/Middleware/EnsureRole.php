<?php

namespace App\Http\Middleware;

use App\Support\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return $this->deny($request, 'Unauthenticated', 401);
        }

        if (! empty($roles) && ! $user->hasRole(...$roles)) {
            return $this->deny($request, 'You do not have permission to access this resource.', 403);
        }

        return $next($request);
    }

    protected function deny(Request $request, string $message, int $status): Response
    {
        if ($request->expectsJson() || $request->is('api/*')) {
            return ApiResponse::error($message, $status);
        }

        abort($status, $message);
    }
}
