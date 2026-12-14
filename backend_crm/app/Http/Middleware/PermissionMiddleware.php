<?php

namespace App\Http\Middleware;

use App\Models\Role;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PermissionMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'message' => 'Non authentifié.'
            ], 401);
        }

        $role = Role::with('permissions')
            ->where('nom', $user->role)
            ->first();

        if (!$role) {
            return response()->json([
                'message' => 'Rôle introuvable.'
            ], 403);
        }

        $hasPermission = $role->permissions
            ->contains('code', $permission);

        if (!$hasPermission) {
            return response()->json([
                'message' => 'Accès refusé.'
            ], 403);
        }

        return $next($request);
    }
}