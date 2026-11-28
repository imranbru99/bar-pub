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

        return back()->with('success', 'Thanks! Oakladle will follow up within one business day.');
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
            'nightly-pub' => [
                'title' => 'Nightly Pub Service',
                'summary' => 'Bar and kitchen service for walk-ins and regulars.',
                'body' => 'Oakladle nightly tickets track tap turns and kitchen pace so last call is not a surprise.',
                'image' => 'https://images.unsplash.com/photo-1514933651103-005eec06c04b?auto=format&fit=crop&w=1600&q=80',
            ],
            'private-back-room' => [
                'title' => 'Private Back Room',
                'summary' => 'Reserved room with deposit and menu minimums.',
                'body' => 'Capacity, AV, and FOH notes live on the booking ticket.',
                'image' => 'https://images.unsplash.com/photo-1572116469696-31de0f17cc34?auto=format&fit=crop&w=1600&q=80',
            ],
            'weekend-brunch' => [
                'title' => 'Weekend Brunch',
                'summary' => 'Brunch plates with coffee and day pours.',
                'body' => 'Brunch shifts get separate prep and staffing from late nights.',
                'image' => 'https://images.unsplash.com/photo-1551024709-8cd1b965a809?auto=format&fit=crop&w=1600&q=80',
            ],
            'full-buyout' => [
                'title' => 'Full Buyout',
                'summary' => 'Whole-house private events.',
                'body' => 'Buyouts include timeline, security notes, and invoice milestones.',
                'image' => 'https://images.unsplash.com/photo-1543007630-9710e4a00a20?auto=format&fit=crop&w=1600&q=80',
            ],
            'trivia-league' => [
                'title' => 'Trivia / League Night',
                'summary' => 'Recurring league nights with tab tracking.',
                'body' => 'League tickets store host notes and prize inventory.',
                'image' => 'https://images.unsplash.com/photo-1605275032267-cb8c0b1f0b0d?auto=format&fit=crop&w=1600&q=80',
            ],
            'keg-event' => [
                'title' => 'Keg Event Package',
                'summary' => 'Reserved kegs for private groups.',
                'body' => 'Keg packages hold cooler space and deposit payments.',
                'image' => 'https://images.unsplash.com/photo-1470337458703-46ad1756a187?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
