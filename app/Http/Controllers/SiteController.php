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

        return back()->with('success', 'Thanks! Worldglyph will follow up within one business day.');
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
            'language-school-admissions' => [
                'title' => 'Language School Admissions',
                'summary' => 'Language School Admissions intake with ERP tracking.',
                'body' => 'Worldglyph language school admissions desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1524178302751-05cacfc2303b?auto=format&fit=crop&w=1600&q=80',
            ],
            'world-language-programs' => [
                'title' => 'World Language Programs',
                'summary' => 'World Language Programs intake with ERP tracking.',
                'body' => 'Worldglyph world language programs desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1517245386807-bb43fc2e71f0?auto=format&fit=crop&w=1600&q=80',
            ],
            'immersion-conversation-labs' => [
                'title' => 'Immersion Conversation Labs',
                'summary' => 'Immersion Conversation Labs intake with ERP tracking.',
                'body' => 'Worldglyph immersion conversation labs desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80',
            ],
            'proficiency-testing-desk' => [
                'title' => 'Proficiency Testing Desk',
                'summary' => 'Proficiency Testing Desk intake with ERP tracking.',
                'body' => 'Worldglyph proficiency testing desk desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1516321318423-f86f620003bb?auto=format&fit=crop&w=1600&q=80',
            ],
            'campus-services-registrar' => [
                'title' => 'Campus Services & Registrar',
                'summary' => 'Campus Services & Registrar intake with ERP tracking.',
                'body' => 'Worldglyph campus services & registrar desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1503676262908-1c51fdaa9353?auto=format&fit=crop&w=1600&q=80',
            ],
            'continuing-world-languages' => [
                'title' => 'Continuing World Languages',
                'summary' => 'Continuing World Languages intake with ERP tracking.',
                'body' => 'Worldglyph continuing world languages desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1513475382585-d06e58be0ef3?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
