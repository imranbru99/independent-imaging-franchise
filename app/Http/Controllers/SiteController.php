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

        return back()->with('success', 'Thanks! Lumenridge will follow up within one business day.');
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
            'mri-exam' => [
                'title' => 'MRI Exam',
                'summary' => 'Outpatient MRI with protocol notes.',
                'body' => 'Lumenridge logs magnet slot and contrast flags on the exam board.',
                'image' => 'https://images.unsplash.com/photo-1581594693702-fbdc51b2763b?auto=format&fit=crop&w=1600&q=80',
            ],
            'ct-exam' => [
                'title' => 'CT Exam',
                'summary' => 'CT with contrast readiness checklists.',
                'body' => 'CT jobs attach prior-auth and kit inventory.',
                'image' => 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?auto=format&fit=crop&w=1600&q=80',
            ],
            'ultrasound-exam' => [
                'title' => 'Ultrasound Exam',
                'summary' => 'Soft-tissue and vascular ultrasound slots.',
                'body' => 'Ultrasound jobs store tech notes and room holds.',
                'image' => 'https://images.unsplash.com/photo-1579684453423-f84349ef60b0?auto=format&fit=crop&w=1600&q=80',
            ],
            'digital-xray' => [
                'title' => 'Digital X-ray',
                'summary' => 'Walk-in friendly X-ray with fast reports.',
                'body' => 'X-ray jobs track walk-in windows and plate use.',
                'image' => 'https://images.unsplash.com/photo-1530026405186-ed1f139313f8?auto=format&fit=crop&w=1600&q=80',
            ],
            'interventional-lite' => [
                'title' => 'Interventional Lite',
                'summary' => 'Light procedures with recovery notes.',
                'body' => 'Interventional jobs attach consent and recovery windows.',
                'image' => 'https://images.unsplash.com/photo-1579154204601-01588f351e67?auto=format&fit=crop&w=1600&q=80',
            ],
            'referrer-portal-desk' => [
                'title' => 'Referrer Portal Desk',
                'summary' => 'Ordering provider status boards.',
                'body' => 'Referrer desks track order intake and report delivery.',
                'image' => 'https://images.unsplash.com/photo-1666214282256-6d7a8ddcf17d?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
