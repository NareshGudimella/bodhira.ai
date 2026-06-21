<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Syllabus;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SchoolSyllabusController extends Controller
{
    public function index()
    {
        /** @var User $admin */
        $admin = Auth::user();
        $school = $admin->school;
        abort_unless($school, 403, 'You are not linked to a school.');

        $optedIds = $school->syllabi()->pluck('syllabi.id')->all();

        $available = Syllabus::where('is_active', true)
            ->orderBy('sort_order')->orderBy('board')->orderBy('grade')
            ->get();

        return view('admin.syllabi', [
            'school' => $school,
            'syllabi' => $available,
            'optedIds' => $optedIds,
        ]);
    }

    public function toggle(Request $request, Syllabus $syllabus)
    {
        /** @var User $admin */
        $admin = Auth::user();
        $school = $admin->school;
        abort_unless($school, 403);

        if ($school->syllabi()->where('syllabi.id', $syllabus->id)->exists()) {
            $school->syllabi()->detach($syllabus->id);
            return back()->with('status', "Unsubscribed from {$syllabus->name}. Its subjects are no longer visible to your students.");
        }

        $school->syllabi()->syncWithoutDetaching([$syllabus->id]);
        return back()->with('status', "Subscribed to {$syllabus->name}. Its subjects now appear in your content library.");
    }
}
