<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PlanController extends Controller
{
    public function index()
    {
        $plans = Plan::orderBy('audience')->orderBy('sort_order')->orderBy('name')->get();
        return view('super.plans.index', compact('plans'));
    }

    public function create()
    {
        return view('super.plans.form', ['plan' => null]);
    }

    public function store(Request $request)
    {
        $data = $this->validatePlan($request);
        Plan::create($this->payload($data));
        return redirect()->route('super.plans')->with('status', 'Plan created.');
    }

    public function edit(Plan $plan)
    {
        return view('super.plans.form', compact('plan'));
    }

    public function update(Request $request, Plan $plan)
    {
        $data = $this->validatePlan($request, $plan);
        $plan->fill($this->payload($data))->save();
        return redirect()->route('super.plans')->with('status', 'Plan updated.');
    }

    public function destroy(Plan $plan)
    {
        $plan->delete();
        return back()->with('status', 'Plan deleted.');
    }

    public function toggle(Plan $plan)
    {
        $plan->update(['is_active' => ! $plan->is_active]);
        return back()->with('status', $plan->is_active ? "Plan {$plan->name} is now active." : "Plan {$plan->name} hidden.");
    }

    protected function validatePlan(Request $request, ?Plan $plan = null): array
    {
        $keyRule = $plan ? Rule::unique('plans', 'key')->ignore($plan->id) : 'unique:plans,key';
        return $request->validate([
            'key' => ['nullable', 'string', 'max:50', 'regex:/^[a-z0-9_]+$/', $keyRule],
            'audience' => ['required', Rule::in(['individual', 'school'])],
            'name' => ['required', 'string', 'max:100'],
            'tagline' => ['nullable', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'features' => ['nullable', 'string'],          // newline-separated in the form
            'monthly_price' => ['required', 'integer', 'min:0', 'max:9999999'],
            'yearly_price' => ['required', 'integer', 'min:0', 'max:99999999'],
            'trial_days' => ['nullable', 'integer', 'min:0', 'max:90'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);
    }

    protected function payload(array $data): array
    {
        $features = collect(explode("\n", (string) ($data['features'] ?? '')))
            ->map(fn ($f) => trim($f))
            ->filter()
            ->values()
            ->all();
        return [
            'key' => $data['key'] ?: Str::slug($data['name'], '_'),
            'audience' => $data['audience'],
            'name' => $data['name'],
            'tagline' => $data['tagline'] ?? null,
            'description' => $data['description'] ?? null,
            'features' => $features,
            'monthly_price' => (int) $data['monthly_price'],
            'yearly_price' => (int) $data['yearly_price'],
            'trial_days' => (int) ($data['trial_days'] ?? 0),
            'is_featured' => (bool) ($data['is_featured'] ?? false),
            'is_active' => (bool) ($data['is_active'] ?? true),
            'sort_order' => (int) ($data['sort_order'] ?? 0),
        ];
    }
}
