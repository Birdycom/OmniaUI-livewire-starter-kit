<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * In production every visitor uses HTTPS: plain HTTP is redirected, and browsers remember it for a year.
 */
class ForceHttps
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Outside production nothing changes.
        if (! app()->isProduction()) {
            return $next($request);
        }

        // Health checks of load balancers use plain http, so /up is passed on unchanged.
        if ($request->is('up')) {
            return $next($request);
        }

        if (! $request->isSecure()) {
            // Accepted from any sender: a proxy that is not in the trusted list would otherwise cause an endless
            // redirect. A client that fakes the header only skips its own redirect.
            if (! str_starts_with((string) $request->header('X-Forwarded-Proto'), 'https')) {
                // 308 keeps the method and the body.
                $status = $request->isMethodCacheable() ? 301 : 308;

                return redirect()->to('https://'.$request->getHttpHost().$request->getRequestUri(), $status);
            }

            // The rest of the app sees HTTPS too, so signed links (email verification) stay valid.
            $request->server->set('HTTPS', 'on');
        }

        $response = $next($request);

        $response->headers->set('Strict-Transport-Security', 'max-age=31536000');

        return $response;
    }
}
