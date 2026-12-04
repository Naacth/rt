<?php

namespace App\Http\Middleware;

use App\Models\PersonalAccessToken;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateTokenOrSession
{
    public function handle(Request $request, Closure $next): Response
    {
        $bearer = $request->bearerToken();

        if ($bearer) {
            $accessToken = PersonalAccessToken::findToken($bearer);
            if (! $accessToken || ! $accessToken->tokenable instanceof User) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }

            $user = $accessToken->tokenable;
            if (! $user->is_active) {
                return response()->json(['message' => 'Account is inactive.'], 403);
            }

            $accessToken->forceFill(['last_used_at' => now()])->save();
            $request->attributes->set('currentAccessToken', $accessToken);
            Auth::setUser($user);
            $request->setUserResolver(fn () => $user);

            return $next($request);
        }

        $user = Auth::guard('web')->user();
        if ($user instanceof User && $user->is_active) {
            Auth::setUser($user);
            $request->setUserResolver(fn () => $user);

            return $next($request);
        }

        return response()->json(['message' => 'Unauthenticated.'], 401);
    }
}

