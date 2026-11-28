<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CustomerMiddleware extends EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string $role = UserRole::Customer->value): Response
    {
        return parent::handle($request, $next, UserRole::Customer->value);
    }
}
