<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string $rolesCsv): Response
    {
        $allowedRoles = array_map('trim', explode(',', $rolesCsv));
        $roleName = optional(Auth::guard('admin')->user()?->role)->name;

        if ($roleName === null || ! in_array($roleName, $allowedRoles, true)) {
            abort(403, 'Bạn không có quyền thực hiện thao tác này.');
        }

        return $next($request);
    }
}
