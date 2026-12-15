<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\GoneController;
use App\Http\Controllers\LegacyRedirectController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\WhatsAppController;
use Illuminate\Support\Facades\Route;

/*
| Pages — the URLs match the old WordPress site so rankings are kept.
| Canonical form has a trailing slash (/about-us/): the AddTrailingSlash
| middleware 301s /about-us → /about-us/, and App\Routing\TrailingSlashUrlGenerator
| makes route()/url() produce the slashed form.
*/
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about-us', [PageController::class, 'about'])->name('about');
Route::get('/our-services', [PageController::class, 'services'])->name('services');
Route::get('/our-projects', [PageController::class, 'projects'])->name('projects');
Route::get('/our-faqs', [PageController::class, 'faqs'])->name('faqs');
Route::get('/contact-us', [PageController::class, 'contact'])->name('contact');

// Old WordPress /service/ slugs that Google still has → closest live service.
// Must be registered BEFORE /service/{slug}, or that route catches them as 404s.
$oldServices = [
    'building-construction' => 'civil-work',
];
foreach ($oldServices as $old => $new) {
    Route::get("/service/{$old}", LegacyRedirectController::class)->defaults('to', "/service/{$new}/");
}
Route::get('/service/{slug}', [ServiceController::class, 'show'])->name('service.show');

// City landing pages (local SEO): /core-cutting-dubai/, /core-cutting-abu-dhabi/, /core-cutting-sharjah/
Route::get('/core-cutting-{city}', [LocationController::class, 'show'])
    ->whereIn('city', ['dubai', 'abu-dhabi', 'sharjah'])
    ->name('location.show');

// Shown after a quote/contact form is sent (noindex, not in the sitemap).
Route::get('/thank-you', [PageController::class, 'thankYou'])->name('thank-you');

Route::post('/contact-us', [ContactController::class, 'store'])
    ->middleware('throttle:6,1')
    ->name('contact.store');

// WhatsApp chat: redirects to wa.me (disallowed in robots.txt, see WhatsAppController)
Route::get('/whatsapp', WhatsAppController::class)->name('whatsapp');

// SEO files
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots']);
Route::get('/llms.txt', [SeoController::class, 'llms']);

/*
|--------------------------------------------------------------------------
| 301s for old WordPress URLs
|--------------------------------------------------------------------------
| One hop, straight to the final (trailing-slash) URL. Invokable controller +
| ->defaults('to', ...) instead of closures, so `php artisan route:cache` works.
*/
$legacy = [
    // removed pages with a close match
    '/our-team' => '/about-us/',
    '/team-details/{any?}' => '/about-us/',
    '/services' => '/our-services/',
    '/our-services/page/{any?}' => '/our-services/',
    '/home' => '/',
    '/portfolio/{any?}' => '/our-projects/',
    '/contact' => '/contact-us/',
    // sitemaps
    '/wp-sitemap.xml' => '/sitemap.xml',
    '/wp-sitemap-{any}.xml' => '/sitemap.xml',
    '/sitemap_index.xml' => '/sitemap.xml',
];
// old short service URLs: /core-cutting/ → /service/core-cutting/ (every service)
foreach (['core-cutting', 'concrete-cutting', 'wall-saw-cutting', 'wire-saw-cutting', 'floor-saw-cutting',
          'concrete-scanning', 'diamond-drilling', 'chemical-anchoring', 'controlled-demolition', 'civil-work'] as $slug) {
    $legacy["/{$slug}"] = "/service/{$slug}/";
}
foreach ($legacy as $uri => $to) {
    Route::get($uri, LegacyRedirectController::class)->where('any', '.*')->defaults('to', $to);
}

/*
| 410 Gone — old WordPress / theme-demo URLs with no close match. These used to
| 301 to the home page, which Google reports as soft 404s. A 410 drops them
| from the index cleanly. Do NOT point these at the home page again.
*/
$gone = [
    '/feed/{any?}',
    '/comments/feed/{any?}',
    '/blog/{any?}',
    '/category/{any?}',
    '/tag/{any?}',
    '/author/{any?}',
    '/pxl-template/{any?}',
    '/wp-includes/{any}',
];
foreach ($gone as $uri) {
    Route::get($uri, GoneController::class)->where('any', '.*');
}
// any old post/page feed: /some-old-post/feed/, /some-old-post/feed/rss2/
Route::get('/{any}/feed/{rest?}', GoneController::class)->where(['any' => '.+', 'rest' => '.*']);

// Old upload images (incl. WordPress size variants like -300x213) → the new optimised WebP.
$oldImages = [
    'WhatsApp-Image-2026-03-26-at-6.54.18-PM-1' => 'core-drilling-wall-1200',
    'WhatsApp-Image-2026-03-26-at-6.54.18-PM-2' => 'core-drilling-floor-1200',
    'WhatsApp-Image-2026-03-26-at-6.54.18-PM' => 'gpr-scan-results-640',
    'WhatsApp-Image-2026-03-26-at-6.54.17-PM-1' => 'gpr-floor-scanning-620',
    'WhatsApp-Image-2026-03-26-at-6.54.17-PM-2' => 'concrete-scanning-column-1200',
    'WhatsApp-Image-2026-03-26-at-6.54.17-PM-3' => 'concrete-scanning-tablet-971',
    'WhatsApp-Image-2026-03-26-at-6.54.17-PM' => 'concrete-scanning-wall-641',
    'WhatsApp-Image-2026-03-26-at-6.36.08-PM-1' => 'core-cutting-pipe-opening-800',
    'WhatsApp-Image-2026-03-26-at-6.36.08-PM' => 'wall-saw-cutting-indoor-600',
    'conncrete-slab-wall-cutting' => 'wall-saw-cutting-slab-960',
    'wall-saw-cutting' => 'wall-saw-blade-on-site-720',
    'Screenshot_2016-08-02-12-13-48' => 'wire-saw-cutting-site-1200',
    'vlcsnap-2025-02-01-19h32m58s984' => 'floor-saw-cutting-car-park-1080',
];
foreach ($oldImages as $stem => $new) {
    Route::get("/wp-content/uploads/{year}/{month}/{$stem}{variant}", LegacyRedirectController::class)
        ->where(['year' => '\d{4}', 'month' => '\d{2}', 'variant' => '(-\d+x\d+)?\.(jpe?g|png|webp)'])
        ->defaults('to', "/assets/images/{$new}.webp");
}
// Anything else under /wp-content (themes, plugins, other uploads) is gone.
Route::get('/wp-content/{any}', GoneController::class)->where('any', '.*');
