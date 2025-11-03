<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class EnsureUserHasRole
{
	public function handle(Request $request, Closure $next, string $roles)
	{
		$user = $request->user();
		$allowedRoles = array_map('trim', explode(',', $roles));
		if (!$user || !in_array($user->role, $allowedRoles, true)) {
			throw new AccessDeniedHttpException('You do not have permission to access this resource.');
		}
		return $next($request);
	}
}


