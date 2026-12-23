<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureLocalFinishedGoodsRequest
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $origin = $request->headers->get('origin') ?? $request->headers->get('referer');
        $originHost = parse_url($origin ?? '', PHP_URL_HOST);
        $originHost = is_string($originHost) ? trim(strtolower($originHost), '[]') : null;

        abort_unless(
            in_array($request->ip(), ['127.0.0.1', '::1'], true)
                && in_array($originHost, ['localhost', '127.0.0.1', '::1'], true),
            Response::HTTP_FORBIDDEN,
        );

        return $next($request);
    }
}
