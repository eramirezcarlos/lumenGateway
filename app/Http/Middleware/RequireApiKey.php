<?php

namespace App\Http\Middleware;

use App\Traits\ApiResponser;
use Closure;
use Illuminate\Http\Response;

class RequireApiKey
{
    use ApiResponser;

    /**
     * Only let a request through when it sends the gateway key as a bearer token.
     * If no key is configured, every request is refused.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $expected = (string) config('services.gateway.api_key');
        $given = (string) $request->bearerToken();

        if ($expected === '' || !hash_equals($expected, $given)) {
            return $this->errorResponse('Unauthenticated', Response::HTTP_UNAUTHORIZED);
        }

        return $next($request);
    }
}
