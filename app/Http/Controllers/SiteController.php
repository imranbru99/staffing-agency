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

        return back()->with('success', 'Thanks! Rosterwell will follow up within one business day.');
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
            'temp-staffing' => [
                'title' => 'Temp Staffing',
                'summary' => 'Short-cover roles with clear shift and skill notes.',
                'body' => 'Rosterwell tickets start dates, rates, and supervisors so temps arrive ready.',
                'image' => 'https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=1600&q=80',
            ],
            'contract-roles' => [
                'title' => 'Contract Roles',
                'summary' => 'Specialists for defined project windows.',
                'body' => 'Contracts include end dates and extension checkpoints on the job.',
                'image' => 'https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?auto=format&fit=crop&w=1600&q=80',
            ],
            'direct-hire' => [
                'title' => 'Direct Hire',
                'summary' => 'Scorecard-led searches for permanent seats.',
                'body' => 'We stage screens and interviews so hiring managers see calibrated candidates.',
                'image' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1600&q=80',
            ],
            'payroll-of-record' => [
                'title' => 'Payroll of Record',
                'summary' => 'W-2 handling for placed workers when scoped.',
                'body' => 'Payroll of record keeps compliance and invoices aligned with hours worked.',
                'image' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1600&q=80',
            ],
            'skills-assessment' => [
                'title' => 'Skills Assessment',
                'summary' => 'Role-specific screens before client interviews.',
                'body' => 'Assessments reduce no-fit interviews and protect candidate experience.',
                'image' => 'https://images.unsplash.com/photo-1542744173-8eaa53b6f8ae?auto=format&fit=crop&w=1600&q=80',
            ],
            'volume-hiring' => [
                'title' => 'Volume Hiring',
                'summary' => 'Batch reqs with shared scorecards and timelines.',
                'body' => 'Volume projects get daily stage counts instead of weekly surprises.',
                'image' => 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
