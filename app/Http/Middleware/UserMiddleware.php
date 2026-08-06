<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class UserMiddleware
{
    /**
     * Verify that the authenticated user is a regular user (not admin or owner)
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated. Please login first.',
                'error' => 'Unauthenticated'
            ], 401);
        }

        if (!$user->isUser()) {
            return response()->json([
                'success' => false,
                'message' => 'User access required to perform this action.',
                'error' => 'Insufficient permissions',
                'data' => [
                    'your_role' => $user->role,
                    'required_role' => 'user',
                ]
            ], 403);
        }

        return $next($request);
    }
}
