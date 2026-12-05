<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
| assets:minify — writes public/assets/css/app.min.css from app.css.
| Edit app.css as normal; deploy.sh runs this after every pull. asset_v()
| serves the .min file only when it is at least as new as the source, so a
| forgotten run falls back to the readable file instead of stale CSS.
|
| Deliberately conservative (no extra dependencies): removes comments and
| whitespace only. Quoted strings are protected, and spaces around + and -
| are kept so calc() keeps working.
*/
Artisan::command('assets:minify', function () {
    foreach (['assets/css/app.css'] as $path) {
        $src = public_path($path);
        $css = file_get_contents($src);

        // protect quoted strings
        $strings = [];
        $css = preg_replace_callback('/"(?:[^"\\\\]|\\\\.)*"|\'(?:[^\'\\\\]|\\\\.)*\'/s', function ($m) use (&$strings) {
            $strings[] = $m[0];

            return "\x00" . (count($strings) - 1) . "\x00";
        }, $css);

        $css = preg_replace('#/\*.*?\*/#s', '', $css);     // comments
        $css = preg_replace('/\s+/', ' ', $css);            // collapse whitespace
        $css = preg_replace('/\s*([{};,>~])\s*/', '$1', $css); // around punctuation
        $css = preg_replace('/:\s+/', ':', $css);            // after colon (never before: ".a :hover" differs)
        $css = str_replace(';}', '}', trim($css));

        $css = preg_replace_callback('/\x00(\d+)\x00/', fn ($m) => $strings[(int) $m[1]], $css);

        if (substr_count($css, '{') !== substr_count($css, '}')) {
            $this->error("{$path}: unbalanced braces after minify, file not written.");

            return 1;
        }

        $out = preg_replace('/\.css$/', '.min.css', $src);
        file_put_contents($out, $css);
        $this->info(sprintf('%s: %s KB → %s KB', $path, round(filesize($src) / 1024, 1), round(strlen($css) / 1024, 1)));
    }

    return 0;
})->purpose('Minify the site CSS into app.min.css');
