<?php

use App\Support\CssMinifier;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
| assets:minify — writes public/assets/css/app.min.css from app.css.
| Edit app.css as normal; deploy.sh runs this after every pull. asset_v()
| also rebuilds the .min file on the first request after app.css changes,
| and falls back to the readable file if building fails.
*/
Artisan::command('assets:minify', function () {
    foreach (['assets/css/app.css'] as $path) {
        $src = public_path($path);
        $out = CssMinifier::build($src);

        if ($out === null) {
            $this->error("{$path}: minify failed (unbalanced braces or not writable), file not written.");

            return 1;
        }

        $this->info(sprintf('%s: %s KB → %s KB', $path, round(filesize($src) / 1024, 1), round(filesize($out) / 1024, 1)));
    }

    return 0;
})->purpose('Minify the site CSS into app.min.css');
