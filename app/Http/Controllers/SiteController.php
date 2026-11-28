<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Ambergrove will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'extraction-run' => [
                'title' => 'Extraction Run',
                'summary' => 'Scheduled extraction with moisture checks and lot coding.',
                'body' => 'Ambergrove extracts on documented lot days so wholesale buyers can trust moisture and blend notes attached to invoices.',
                'image' => 'https://images.unsplash.com/photo-1587049352846-4a7b5795f71a?auto=format&fit=crop&w=1600&q=80',
            ],
            'bottling-lot' => [
                'title' => 'Bottling Lot',
                'summary' => 'Jar fills, labeling, and case packing for retail and wholesale SKUs.',
                'body' => 'Bottling days allocate glass, lids, and labels from inventory so shelf counts match the ERP after the run.',
                'image' => 'https://images.unsplash.com/photo-1471943311425-4f7a4e8b8c2c?auto=format&fit=crop&w=1600&q=80',
            ],
            'wholesale-fulfillment' => [
                'title' => 'Wholesale Fulfillment',
                'summary' => 'Case picks, invoices, and route delivery for grocers and cafes.',
                'body' => 'Wholesale orders pull from lot-tracked stock with delivery appointments so stores receive the jars they ordered.',
                'image' => 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=1600&q=80',
            ],
            'farm-stand-retail' => [
                'title' => 'Farm-Stand Retail',
                'summary' => 'Saturday stand sales with tasting notes and seasonal SKUs.',
                'body' => 'The farm stand runs on the same inventory as wholesale so popular jars are not oversold online.',
                'image' => 'https://images.unsplash.com/photo-1488459716781-31db52582fe9?auto=format&fit=crop&w=1600&q=80',
            ],
            'gift-packing' => [
                'title' => 'Gift Packing',
                'summary' => 'Curated honey gift sets for corporate and tourism buyers.',
                'body' => 'Gift packs combine varietals with branded inserts and ship dates tracked against inventory holds.',
                'image' => 'https://images.unsplash.com/photo-1513885535751-8b9238bd345a?auto=format&fit=crop&w=1600&q=80',
            ],
            'apiary-tour' => [
                'title' => 'Apiary Tour',
                'summary' => 'Small-group yard tours with tasting and producer Q&A.',
                'body' => 'Tours are scheduled around active yard work so guests see real production without disrupting extraction days.',
                'image' => 'https://images.unsplash.com/photo-1507427100689-2bf8574e32d4?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
