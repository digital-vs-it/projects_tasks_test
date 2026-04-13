<?php

namespace App\Http\Middleware;

use App\Models\ApiToken;
use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateApiToken
{
    /**
     * Handle an incoming request.
     *
     * @param Closure(Request): (Response)  $next
     * @return Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        $plainToken = $request->bearerToken();

        if ($plainToken) {
            $token = ApiToken::query()
                ->with('user')
                ->where('token', hash('sha256', $plainToken))
                ->first();

            if (! $token || ! $token->user) {
                throw new UnauthorizedHttpException('Bearer', 'Unauthenticated.');
            }

            Auth::setUser($token->user);
            $request->attributes->set('apiToken', $token);
            $token->forceFill(['last_used_at' => now()])->save();
        } elseif (! Auth::check()) {
            throw new UnauthorizedHttpException('Bearer', 'Unauthenticated.');
        }

        return $next($request);
    }
}
