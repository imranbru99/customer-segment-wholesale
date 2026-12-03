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

        return back()->with('success', 'Thanks! Slatepeak will follow up within one business day.');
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
            'record' => [
                'title' => 'Customer Segment Wholesale',
                'category' => 'Wholesale',
                'blurb' => 'Order number, Account, Channel, Window start, Tax, Approved',
                'body' => 'Quietdock records Customer Segment Wholesale for Customer Segment Wholesale in Johannesburg.',
                'image' => '',
            ],
            'party' => [
                'title' => 'Accounts · Customer Segment Wholesale',
                'category' => 'Wholesale',
                'blurb' => 'Account, Contact, Location, Quantity, Handler, Sequence',
                'body' => 'Quietdock records Accounts · Customer Segment Wholesale for Customer Segment Wholesale in Johannesburg.',
                'image' => '',
            ],
            'cash' => [
                'title' => 'Money · Quietdock',
                'category' => 'Wholesale',
                'blurb' => 'Currency, Late fee, Approved, Issued, Paid, Method',
                'body' => 'Quietdock records Money · Quietdock for Customer Segment Wholesale in Johannesburg.',
                'image' => '',
            ],
            'crew' => [
                'title' => 'Crew · Johannesburg',
                'category' => 'Wholesale',
                'blurb' => 'Badge, Language, Shift, Active, Review, Overtime ok',
                'body' => 'Quietdock records Crew · Johannesburg for Customer Segment Wholesale in Johannesburg.',
                'image' => '',
            ],
            'supply' => [
                'title' => 'Suppliers · Customer Segment Wholesale',
                'category' => 'Wholesale',
                'blurb' => 'Currency, Pack quantity, Last cost, Lead days, Preferred, Supply note',
                'body' => 'Quietdock records Suppliers · Customer Segment Wholesale for Customer Segment Wholesale in Johannesburg.',
                'image' => '',
            ],
            'diary' => [
                'title' => 'Diary · Quietdock',
                'category' => 'Wholesale',
                'blurb' => 'Owner, Location, Closed, File reference, Next step, Extra note',
                'body' => 'Quietdock records Diary · Quietdock for Customer Segment Wholesale in Johannesburg.',
                'image' => '',
            ],
        ];
    }
}
