<?php

if (! function_exists('asset_v')) {
    /**
     * asset() with a ?v=filemtime cache-buster, so browsers can cache
     * CSS/JS for a long time and still get changes straight away.
     */
    function asset_v(string $path): string
    {
        $file = public_path($path);

        // Serve the minified CSS. It is built here on the first request after
        // app.css changes (deploy.sh also builds it with `php artisan
        // assets:minify`), so a deploy without SSH still gets minified CSS.
        // If building fails the readable file is served instead.
        if (str_ends_with($path, '.css') && is_file($file)) {
            $minFile = public_path($min = preg_replace('/\.css$/', '.min.css', $path));
            if ((is_file($minFile) && filemtime($minFile) >= filemtime($file)) || \App\Support\CssMinifier::build($file)) {
                clearstatcache(true, $minFile);
                [$path, $file] = [$min, $minFile];
            }
        }

        return asset($path) . (is_file($file) ? '?v=' . filemtime($file) : '');
    }
}

if (! function_exists('tel_link')) {
    function tel_link(): string
    {
        return 'tel:' . config('site.phone_raw');
    }
}

if (! function_exists('whatsapp_link')) {
    /**
     * Internal /whatsapp/ redirect (see WhatsAppController), not wa.me itself:
     * wa.me returns 429 to site-audit crawlers, which flag it as a broken link.
     */
    function whatsapp_link(?string $text = null): string
    {
        $url = route('whatsapp');

        return $text === null || $text === config('site.whatsapp_text') ? $url : $url . '?text=' . rawurlencode($text);
    }
}
