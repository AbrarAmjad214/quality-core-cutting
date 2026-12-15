<?php

namespace App\Http\Middleware;

use App\Http\Controllers\GoneController;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * 410 Gone for old WordPress ID links: /?attachment_id=2584, /?p=12, /?page_id=5.
 *
 * Laravel ignores unknown query strings, so these showed the home page with a
 * 200. Only numeric IDs on the home URL match; ad and campaign parameters
 * (gclid, utm_*) are never affected.
 */
class GoneWordPressIds
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->getPathInfo() === '/' && in_array($request->getMethod(), ['GET', 'HEAD'], true)) {
            foreach (['attachment_id', 'p', 'page_id'] as $key) {
                $id = $request->query($key);
                if (is_string($id) && ctype_digit($id)) {
                    return app(GoneController::class)();
                }
            }
        }

        return $next($request);
    }
}
