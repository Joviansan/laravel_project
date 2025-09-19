<?php

namespace App\Http\Middleware;

use App\Models\Role;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    // App\Http\Middleware\RoleMiddleware.php
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $roleName = Role::findOrFail(Auth::user()->role_id)->name;
        if (!Auth::check() || !in_array($roleName, $roles)) {
            return back(); // kalau tidak sesuai role
        }

        return $next($request);
    }
}
