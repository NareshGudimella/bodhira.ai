<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Cms\ContactMessage;
use App\Models\Cms\DemoRequest;
use App\Models\Cms\NewsletterSubscriber;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LeadController extends Controller
{
    /** Demo registrations, filtered by the School / Student tab. */
    public function demos(Request $request)
    {
        $type = in_array($request->query('type'), ['school', 'student'], true)
            ? $request->query('type')
            : 'school';

        $demos = DemoRequest::ofType($type)
            ->when($request->query('status'), fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $counts = [
            'school' => DemoRequest::where('type', 'school')->count(),
            'student' => DemoRequest::where('type', 'student')->count(),
        ];

        return view('cms.leads.demos', compact('demos', 'type', 'counts'));
    }

    public function demoStatus(Request $request, DemoRequest $demo)
    {
        $demo->update($request->validate([
            'status' => ['required', Rule::in(['new', 'contacted', 'scheduled', 'closed'])],
        ]));

        return back()->with('status', 'Demo request updated.');
    }

    public function demoDestroy(DemoRequest $demo)
    {
        $demo->delete();

        return back()->with('status', 'Demo request deleted.');
    }

    public function demosExport(Request $request): StreamedResponse
    {
        $type = in_array($request->query('type'), ['school', 'student'], true) ? $request->query('type') : null;

        return $this->csv(
            ($type ?: 'all').'-demo-requests.csv',
            ['Type', 'Name', 'Email', 'Phone', 'City', 'Board', 'Organization', 'Designation', 'Students', 'Class', 'Message', 'Status', 'Received'],
            DemoRequest::ofType($type)->latest()->cursor(),
            fn (DemoRequest $d) => [$d->type, $d->name, $d->email, $d->phone, $d->city, $d->board, $d->organization, $d->designation, $d->student_count, $d->grade, $d->message, $d->status, $d->created_at]
        );
    }

    public function contacts(Request $request)
    {
        $messages = ContactMessage::query()
            ->when($request->query('status'), fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('cms.leads.contacts', compact('messages'));
    }

    public function contactStatus(Request $request, ContactMessage $message)
    {
        $message->update($request->validate([
            'status' => ['required', 'in:new,read,replied,archived'],
        ]));

        return back()->with('status', 'Message status updated.');
    }

    public function contactDestroy(ContactMessage $message)
    {
        $message->delete();

        return back()->with('status', 'Message deleted.');
    }

    public function contactsExport(): StreamedResponse
    {
        return $this->csv('contact-messages.csv',
            ['Name', 'Email', 'Phone', 'Subject', 'Message', 'Status', 'Received'],
            ContactMessage::latest()->cursor(),
            fn (ContactMessage $m) => [$m->name, $m->email, $m->phone, $m->subject, $m->message, $m->status, $m->created_at]
        );
    }

    public function subscribers(Request $request)
    {
        $subscribers = NewsletterSubscriber::query()
            ->when($request->query('status'), fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(30)
            ->withQueryString();

        return view('cms.leads.subscribers', compact('subscribers'));
    }

    public function subscriberDestroy(NewsletterSubscriber $subscriber)
    {
        $subscriber->delete();

        return back()->with('status', 'Subscriber removed.');
    }

    public function subscribersExport(): StreamedResponse
    {
        return $this->csv('newsletter-subscribers.csv',
            ['Email', 'Name', 'Status', 'Subscribed'],
            NewsletterSubscriber::latest()->cursor(),
            fn (NewsletterSubscriber $s) => [$s->email, $s->name, $s->status, $s->created_at]
        );
    }

    protected function csv(string $filename, array $headers, iterable $rows, callable $map): StreamedResponse
    {
        return response()->streamDownload(function () use ($headers, $rows, $map) {
            $out = fopen('php://output', 'w');
            fputcsv($out, $headers);
            foreach ($rows as $row) {
                fputcsv($out, $map($row));
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
