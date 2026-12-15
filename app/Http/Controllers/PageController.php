<?php

namespace App\Http\Controllers;

use App\Support\Content;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'services' => Content::services(),
            'company' => Content::company(),
        ]);
    }

    public function about(): View
    {
        return view('pages.about', [
            'services' => Content::services(),
            'company' => Content::company(),
        ]);
    }

    public function services(): View
    {
        return view('pages.services', [
            'services' => Content::services(),
            'company' => Content::company(),
        ]);
    }

    public function projects(): View
    {
        return view('pages.projects', [
            'services' => Content::services(),
            'company' => Content::company(),
        ]);
    }

    public function faqs(): View
    {
        return view('pages.faqs', [
            'faqs' => Content::get('faqs'),
            'services' => Content::services(),
        ]);
    }

    public function contact(): View
    {
        return view('pages.contact', [
            'services' => Content::services(),
        ]);
    }

    /**
     * Thank-you page after the form is sent. Only reachable within 30 minutes
     * of a real submission (so a reload still works), otherwise → contact page.
     * That keeps visits to this URL a clean signal for conversion tracking.
     */
    public function thankYou(Request $request): View|RedirectResponse
    {
        $lead = $request->session()->get('lead');
        if (! $lead || now()->timestamp - ($lead['at'] ?? 0) > 1800) {
            return redirect()->route('contact');
        }

        return view('pages.thank-you', [
            'lead' => $lead,
            // set once per submission, so the generate_lead event never fires twice on reload
            'leadEvent' => $request->session()->get('lead_event'),
            'services' => Content::services(),
        ]);
    }
}
