<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware extends EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string $role = UserRole::Admin->value): Response
    {
        return parent::handle($request, $next, UserRole::Admin->value);
    }
}
