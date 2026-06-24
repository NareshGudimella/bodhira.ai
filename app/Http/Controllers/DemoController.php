<?php

namespace App\Http\Controllers;

use App\Models\Cms\DemoRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DemoController extends Controller
{
    /** The "Book a Demo" registration form (School or Student). */
    public function form(Request $request)
    {
        // Optional ?as=school|student preselects the tab.
        $type = in_array($request->query('as'), ['school', 'student'], true)
            ? $request->query('as')
            : 'school';

        return view('book-demo', ['preselect' => $type]);
    }

    /** Store a demo registration; fields validated per chosen type. */
    public function store(Request $request)
    {
        $type = $request->input('type');

        $base = [
            'type' => ['required', Rule::in(['school', 'student'])],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['required', 'string', 'max:20'],
            'city' => ['nullable', 'string', 'max:80'],
            'board' => ['nullable', 'string', 'max:40'],
            'message' => ['nullable', 'string', 'max:1000'],
        ];

        $specific = $type === 'school'
            ? [
                'organization' => ['required', 'string', 'max:160'],
                'designation' => ['nullable', 'string', 'max:80'],
                'student_count' => ['nullable', 'string', 'max:30'],
            ]
            : [
                'grade' => ['required', 'string', 'max:30'],
                'organization' => ['nullable', 'string', 'max:160'], // current school (optional)
            ];

        $data = $request->validate($base + $specific);

        DemoRequest::create($data + ['status' => 'new']);

        return redirect()
            ->route('book.demo')
            ->with('demo_success', "Thanks! We've received your details and our team will reach out to schedule your demo.");
    }
}
