<?php

namespace App\Http\Controllers\Api\V1\Student;

use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Resources\SubjectResource;
use App\Services\StudentService;
use App\Support\BadgeCatalog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StudentHomeController extends ApiController
{
    public function __construct(protected StudentService $service) {}

    public function home(Request $request): JsonResponse
    {
        $data = $this->service->dashboard($request->user());
        $data['subjects'] = SubjectResource::collection($data['subjects'])->resolve($request);

        return $this->ok($data);
    }

    public function profile(Request $request): JsonResponse
    {
        return $this->ok($this->service->profileSummary($request->user()));
    }

    /**
     * Full achievement-badge collection (earned + locked) with tier visuals —
     * the same data the web "My Badges" page renders, shaped for the app.
     */
    public function badges(Request $request): JsonResponse
    {
        $earned = $request->user()->achievements()->latest('earned_at')->get()->keyBy('kind');
        $collection = BadgeCatalog::collection($earned);

        $badges = array_map(fn ($b) => [
            'key' => $b['key'],
            'title' => $b['title'],
            'icon' => $b['icon'],
            'tier' => $b['tier'],
            'tier_label' => $b['tierMeta']['label'],
            'colors' => $b['tierMeta']['stops'],
            'glow' => $b['tierMeta']['glow'],
            'xp' => $b['xp'],
            'desc' => $b['desc'],
            'earned' => $b['earned'],
            'earned_at' => $b['earned_at']?->toIso8601String(),
        ], $collection['badges']);

        return $this->ok([
            'badges' => $badges,
            'earned_count' => $collection['earned_count'],
            'total' => $collection['total'],
            'total_xp' => $collection['total_xp'],
            'completion_percent' => $collection['completion_percent'],
        ]);
    }
}
