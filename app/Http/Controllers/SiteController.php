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

        return back()->with('success', 'Thanks! Steamwell will follow up within one business day.');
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
            'custom-blend' => [
                'title' => 'Custom Blend Development',
                'summary' => 'Recipe development with cupping rounds and locked ratios.',
                'body' => 'Steamwell iterates until the lock is signed, then stores ratios against leaf lot IDs.',
                'image' => 'https://images.unsplash.com/photo-1564890369479-c4d0b8a3e0a2?auto=format&fit=crop&w=1600&q=80',
            ],
            'wholesale-leaf' => [
                'title' => 'Wholesale Loose Leaf',
                'summary' => 'Case packs of house and client blends for cafes and retailers.',
                'body' => 'Reorders pull the locked recipe so flavor drift is caught at the scale, not the cup.',
                'image' => 'https://images.unsplash.com/photo-1576092768241-dec231879fc3?auto=format&fit=crop&w=1600&q=80',
            ],
            'private-label-tins' => [
                'title' => 'Private-Label Tins',
                'summary' => 'Branded tins with artwork, net weight, and allergen panels.',
                'body' => 'Label proofs and pack counts live on the same job as the blend lock.',
                'image' => 'https://images.unsplash.com/photo-1594631252845-29fc4cc8cde9?auto=format&fit=crop&w=1600&q=80',
            ],
            'hotel-amenity' => [
                'title' => 'Hotel Amenity Kits',
                'summary' => 'In-room tea kits with brew instructions and reorder cadence.',
                'body' => 'Housekeeping usage forecasts drive production slots.',
                'image' => 'https://images.unsplash.com/photo-1571934811356-5cc061b6821f?auto=format&fit=crop&w=1600&q=80',
            ],
            'seasonal-menu' => [
                'title' => 'Seasonal Menu Blends',
                'summary' => 'Limited blends timed to cafe menus and holidays.',
                'body' => 'Seasonal jobs expire deliberately so leftover leaf is not forced into next season.',
                'image' => 'https://images.unsplash.com/photo-1544787219-7f47ccb76574?auto=format&fit=crop&w=1600&q=80',
            ],
            'tasting-workshop' => [
                'title' => 'Tasting Workshops',
                'summary' => 'Staff training on brew parameters and blend stories.',
                'body' => 'Workshops produce tasting cards teams can reuse on shift.',
                'image' => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
