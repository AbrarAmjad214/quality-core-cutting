<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * /whatsapp/ → https://wa.me/<number>?text=...
 *
 * Pages link here instead of straight to wa.me. wa.me answers site-audit
 * crawlers (Semrush, Ahrefs...) with "429 Too Many Requests", which they
 * report as broken external links on every page. /whatsapp/ is disallowed
 * in robots.txt, so crawlers stop there; visitors are redirected instantly.
 */
class WhatsAppController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $text = mb_substr((string) $request->query('text', config('site.whatsapp_text')), 0, 500);

        return (new RedirectResponse('https://wa.me/' . config('site.whatsapp') . '?text=' . rawurlencode($text), 302))
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }
}
