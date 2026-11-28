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

        return back()->with('success', 'Thanks! Cratewise will follow up within one business day.');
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
            'custom-packing' => [
                'title' => 'Custom Packing',
                'summary' => 'Measured packs with foam, voids, and fragile flags.',
                'body' => 'Pack jobs list materials used so claims and reorders stay honest.',
                'image' => 'https://images.unsplash.com/photo-1605745341112-85968b19335b?auto=format&fit=crop&w=1600&q=80',
            ],
            'multi-carrier-shipping' => [
                'title' => 'Multi-Carrier Shipping',
                'summary' => 'UPS, FedEx, USPS, and regional quotes at one desk.',
                'body' => 'Ship jobs store carrier, service level, and tracking on the same card.',
                'image' => 'https://images.unsplash.com/photo-1553413077-190dd305871c?auto=format&fit=crop&w=1600&q=80',
            ],
            'wooden-crating' => [
                'title' => 'Wooden Crating',
                'summary' => 'Built crates for art, instruments, and machinery parts.',
                'body' => 'Crate builds include dimensions, wood grade, and ISPM notes when needed.',
                'image' => 'https://images.unsplash.com/photo-1566576912321-d58ddd7a6088?auto=format&fit=crop&w=1600&q=80',
            ],
            'freight-drop-off' => [
                'title' => 'Freight Drop-Off',
                'summary' => 'LTL appointment coordination from the counter.',
                'body' => 'Freight jobs capture BOL photos and dock windows.',
                'image' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1600&q=80',
            ],
            'packing-supply-retail' => [
                'title' => 'Packing Supply Retail',
                'summary' => 'Boxes, tape, mailers, and foam on the shelf.',
                'body' => 'Retail SKUs decrement against pack jobs and walk-in sales.',
                'image' => 'https://images.unsplash.com/photo-1578574577315-52ac17532c2d?auto=format&fit=crop&w=1600&q=80',
            ],
            'ecom-return-relabel' => [
                'title' => 'Ecom Return Relabel',
                'summary' => 'Reprint and rebox returns for marketplace sellers.',
                'body' => 'Return jobs log original label, new label, and materials used.',
                'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
