<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Traits\ResponseTrait;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TokenCheck
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = request()->bearerToken();
        if (!$token) {
            return response()->json(['message' => 'failed'], 401);
        }
        $user = User::query()->firstWhere('token', $token);
        if (!$user) {
            return response()->json(['message' => 'failed'], 401);
        }
        auth()->login($user);

        return $next($request);
    }
}
