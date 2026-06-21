<?php

namespace App\Http\Controllers;

use App\Models\Cms\BlogCategory;
use App\Models\Cms\BlogPost;
use App\Models\Cms\ContactMessage;
use App\Models\Cms\Faq;
use App\Models\Cms\NewsletterSubscriber;
use App\Models\StudentEnquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class PageController extends Controller
{
    public function home()
    {
        return view('home');
    }

    /** Public "interested student" registration / enquiry form. */
    public function enquiryForm()
    {
        return view('student-registration');
    }

    public function enquiryStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['required', 'string', 'max:20'],
            'grade' => ['nullable', 'string', 'max:20'],
            'board' => ['nullable', 'string', 'max:40'],
            'city' => ['nullable', 'string', 'max:80'],
            'school_name' => ['nullable', 'string', 'max:160'],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        StudentEnquiry::create($data);

        return back()->with('status', 'Thank you! Your details have been submitted — our team will reach out to you soon.');
    }

    public function show(string $page)
    {
        abort_unless(View::exists($page), 404);

        return view($page);
    }

    /** Public contact form — persisted as a CRM-ready lead for the admin. */
    public function contactSubmit(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'email' => ['required', 'email', 'max:200'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:200'],
            'message' => ['nullable', 'string', 'max:5000'],
        ]);

        try {
            ContactMessage::create($data + [
                'status' => 'new',
                'source' => $request->headers->get('referer'),
                'ip_address' => $request->ip(),
                'user_agent' => substr((string) $request->userAgent(), 0, 320),
            ]);
        } catch (\Throwable $e) {
            // If the CMS leads table isn't migrated, still acknowledge gracefully.
        }

        return back()->with('status', 'Thanks — your message has been received. We will get back to you shortly.');
    }

    /** Public newsletter opt-in (footer form). */
    public function newsletterSubscribe(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:200'],
            'name' => ['nullable', 'string', 'max:160'],
        ]);

        try {
            NewsletterSubscriber::updateOrCreate(
                ['email' => $data['email']],
                ['name' => $data['name'] ?? null, 'status' => 'subscribed', 'ip_address' => $request->ip()],
            );
        } catch (\Throwable $e) {
            // ignore if table missing
        }

        return back()->with('newsletter_status', 'You are subscribed — thank you!');
    }

    // ---- Public blog (dynamic from the CMS) ---------------------------

    public function blogIndex(Request $request)
    {
        $posts = BlogPost::live()->with('category')
            ->when($request->query('category'), function ($q, $slug) {
                $q->whereHas('category', fn ($c) => $c->where('slug', $slug));
            })
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        $featured = BlogPost::live()->featured()->latest('published_at')->first();
        $categories = BlogCategory::active()->withCount(['posts' => fn ($q) => $q->live()])->orderBy('sort_order')->get();

        return view('cms.blog.index', compact('posts', 'featured', 'categories'));
    }

    /** Public FAQ page — dynamic from the CMS FAQ manager, grouped by category. */
    public function faq()
    {
        $faqs = Faq::active()->orderBy('sort_order')->orderBy('id')->get();
        $grouped = $faqs->groupBy(fn ($f) => $f->category ?: 'General');

        return view('faq', compact('faqs', 'grouped'));
    }

    /** Public Success Stories — articles in the CMS "Success Stories" category. */
    public function successStories(Request $request)
    {
        $category = BlogCategory::where('slug', 'success-stories')->first();

        $stories = BlogPost::live()->with('category')
            ->when($category, fn ($q) => $q->where('blog_category_id', $category->id))
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        return view('success-stories', compact('stories', 'category'));
    }

    public function blogShow(BlogPost $post)
    {
        abort_unless($post->status === 'published' && $post->published_at && $post->published_at->isPast(), 404);

        $post->loadMissing(['category', 'author', 'tags']);
        $post->increment('views');

        $related = BlogPost::live()
            ->where('id', '!=', $post->id)
            ->when($post->blog_category_id, fn ($q) => $q->where('blog_category_id', $post->blog_category_id))
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('cms.blog.show', compact('post', 'related'));
    }
}
