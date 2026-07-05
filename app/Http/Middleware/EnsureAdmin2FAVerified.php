<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin2FAVerified
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        if ($user && $user->isAdmin()) {
            // Check if 2FA is required and not verified in the session
            if ($user->two_factor_code && !$request->session()->get('admin_2fa_verified')) {
                return redirect()->route('admin.2fa.show');
            }
        }
        return $next($request);
    }
}
