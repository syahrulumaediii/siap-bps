<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PermissionMiddleware
{
    /**
     * Allow the request only when the authenticated user has all given permissions.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$permissions): Response
    {
        $user = $request->user();

        if ($user === null) {
            abort(Response::HTTP_FORBIDDEN);
        }

        foreach ($permissions as $permission) {
            if (! $user->can($permission)) {
                abort(Response::HTTP_FORBIDDEN);
            }
        }

        return $next($request);
    }
}
