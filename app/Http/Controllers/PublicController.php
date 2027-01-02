<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ContactInquiry;
use App\Models\Country;
use App\Models\Faq;
use App\Models\Page;
use App\Models\PhoneNumber;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class PublicController extends Controller
{
    public function home(): View
    {
        $countries = Country::query()
            ->withCount(['phoneNumbers' => fn ($query) => $query->where('status', 'active')])
            ->where('is_active', true)
            ->orderBy('display_order')
            ->get();

        $featuredNumbers = PhoneNumber::query()
            ->with('country')
            ->where('is_featured', true)
            ->where('status', 'active')
            ->orderBy('display_order')
            ->limit(6)
            ->get();
        $faqs = Faq::query()->where('is_active', true)->orderBy('display_order')->get();

        return view('home', compact('countries', 'featuredNumbers', 'faqs'));
    }

    public function countries(): View
    {
        $countries = Country::query()
            ->withCount(['phoneNumbers' => fn ($query) => $query->where('status', 'active')])
            ->where('is_active', true)
            ->orderBy('display_order')
            ->paginate(15);

        return view('countries', compact('countries'));
    }

    public function country(Country $country): View
    {
        $numbers = $country->phoneNumbers()
            ->where('status', 'active')
            ->orderBy('display_order')
            ->paginate(12);

        return view('country', compact('country', 'numbers'));
    }

    public function inbox(PhoneNumber $phoneNumber): View
    {
        abort_unless($phoneNumber->status === 'active', 404);

        $phoneNumber->load('country');
        $messages = $phoneNumber->messages()->paginate(20);

        return view('inbox', compact('phoneNumber', 'messages'));
    }

    public function page(Page $page): View
    {
        abort_unless($page->is_published, 404);

        return view('page', compact('page'));
    }

    public function blog(): View
    {
        $articles = Article::with('category')
            ->where('status', 'published')
            ->where(fn ($query) => $query->whereNull('published_at')->orWhere('published_at', '<=', now()))
            ->latest('published_at')
            ->paginate(12);

        return view('blog', compact('articles'));
    }

    public function article(Article $article): View
    {
        abort_unless($article->status === 'published', 404);

        return view('article', compact('article'));
    }

    public function sitemap(): Response
    {
        $urls = [
            route('home'),
            route('countries'),
            route('blog'),
        ];
        $urls = array_merge($urls, Country::where('is_active', true)->get()->map(fn (Country $country): string => route('country', $country))->all());
        $urls = array_merge($urls, PhoneNumber::where('status', 'active')->get()->map(fn (PhoneNumber $number): string => route('inbox', $number))->all());
        $urls = array_merge($urls, Page::where('is_published', true)->get()->map(fn (Page $page): string => route('page', $page))->all());
        $urls = array_merge($urls, Article::where('status', 'published')->get()->map(fn (Article $article): string => route('article', $article))->all());

        $xml = '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        foreach ($urls as $url) {
            $xml .= '<url><loc>'.e($url).'</loc></url>';
        }
        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }

    public function robots(): Response
    {
        $content = "User-agent: *\nDisallow: /control-panel/\nDisallow: /storage/\nAllow: /\nSitemap: ".route('sitemap')."\n";

        return response($content, 200, ['Content-Type' => 'text/plain']);
    }

    public function contact(): View
    {
        return view('contact');
    }

    public function submitContact(Request $request): RedirectResponse
    {
        $key = 'contact:'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages(['email' => 'Too many submissions. Please try again later.']);
        }
        RateLimiter::hit($key, 60);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
            'website' => ['nullable', 'prohibited'],
        ]);

        ContactInquiry::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'subject' => $data['subject'],
            'message' => $data['message'],
        ]);

        return redirect()->route('contact')->with('success', 'Thank you. Your inquiry has been received.');
    }
}
