<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\Middleware\Authenticate;

class AuthenticateAdmin extends Authenticate
{
    public function handle($request, Closure $next, ...$guards)
    {
        return parent::handle(
            $request,
            function ($request) use ($next) {
                if (! $request->user() || ! $request->user()->is_admin) {
                    abort(403);
                }

                return $next($request);
            },
            ...$guards
        );
    }
}
