<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DriverMiddleware extends EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string $role = UserRole::Driver->value): Response
    {
        return parent::handle($request, $next, UserRole::Driver->value);
    }
}
