<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Cms\BlogPost;
use App\Models\Cms\ContactMessage;
use App\Models\Cms\NewsletterSubscriber;
use App\Models\Cms\Page;
use App\Models\Cms\Service;
use App\Models\Cms\Testimonial;
use App\Models\StudentEnquiry;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            ['label' => 'Published pages', 'value' => Page::published()->count(), 'icon' => 'fa-file-lines', 'href' => route('cms.pages.index')],
            ['label' => 'Blog posts', 'value' => BlogPost::count(), 'icon' => 'fa-pen-nib', 'href' => route('cms.posts.index')],
            ['label' => 'New messages', 'value' => ContactMessage::where('status', 'new')->count(), 'icon' => 'fa-inbox', 'href' => route('cms.contacts.index')],
            ['label' => 'Subscribers', 'value' => NewsletterSubscriber::where('status', 'subscribed')->count(), 'icon' => 'fa-envelope-open-text', 'href' => route('cms.subscribers.index')],
        ];

        $content = [
            ['label' => 'Services', 'value' => Service::count(), 'href' => route('cms.services.index')],
            ['label' => 'Testimonials', 'value' => Testimonial::count(), 'href' => route('cms.testimonials.index')],
            ['label' => 'Student enquiries', 'value' => StudentEnquiry::count(), 'href' => '#'],
        ];

        $recentMessages = ContactMessage::latest()->limit(6)->get();
        $recentPosts = BlogPost::with('category')->latest()->limit(6)->get();

        return view('cms.dashboard', compact('stats', 'content', 'recentMessages', 'recentPosts'));
    }
}
