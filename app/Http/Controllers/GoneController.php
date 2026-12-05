<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

/**
 * 410 Gone for old WordPress / theme-demo URLs that have no close match on
 * the new site (tag, category, feed, author, demo templates, wp-includes).
 *
 * Redirecting these to the home page made Google treat them as soft 404s;
 * a 410 tells it plainly that they are gone for good, so they drop out of
 * the index faster. Visitors still see the normal "not found" page.
 */
class GoneController extends Controller
{
    public function __invoke(): Response
    {
        return response()->view('errors.404', ['gone' => true], 410);
    }
}
