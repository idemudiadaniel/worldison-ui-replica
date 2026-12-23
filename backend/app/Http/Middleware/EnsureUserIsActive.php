<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActive
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if ($user && (! $user->is_active || ($user->status !== null && $user->status !== 'approved'))) {
            return response()->json([
                'code' => $user->is_active ? 'ACCOUNT_NOT_APPROVED' : 'ACCOUNT_DEACTIVATED',
                'message' => $user->is_active ? 'This account is not approved.' : 'This account has been deactivated.',
            ], 403);
        }

        return $next($request);
    }
}
