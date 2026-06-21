<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Cms\Page;
use App\Models\Cms\PageSection;
use App\Services\FileUploadService;
use App\Support\Audit;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PageController extends Controller
{
    /** Section types the builder can add, with friendly labels. */
    public const SECTION_TYPES = [
        'hero' => 'Hero', 'about' => 'About', 'stats' => 'Stats / Counters',
        'services' => 'Services grid', 'features' => 'Features grid', 'promo' => 'Promo banner',
        'testimonials' => 'Testimonials', 'faq' => 'FAQ', 'team' => 'Team',
        'logos' => 'Logo cloud', 'cta' => 'Call to action', 'contact_form' => 'Contact form',
        'rich_text' => 'Rich text',
    ];

    public function index()
    {
        $pages = Page::withCount('sections')->orderBy('sort_order')->orderBy('name')->get();

        return view('cms.pages.index', compact('pages'));
    }

    public function create()
    {
        return view('cms.pages.form', ['page' => null]);
    }

    public function store(Request $request)
    {
        $data = $this->validatePage($request);
        $page = Page::create($this->payload($data));
        Audit::log('cms.page.created', $page);

        return redirect()->route('cms.pages.edit', $page)->with('status', 'Page created — now add sections.');
    }

    public function edit(Page $page)
    {
        $page->load('sections');

        return view('cms.pages.edit', [
            'page' => $page,
            'sectionTypes' => self::SECTION_TYPES,
        ]);
    }

    public function update(Request $request, Page $page)
    {
        $data = $this->validatePage($request, $page);
        $page->fill($this->payload($data))->save();
        Audit::log('cms.page.updated', $page);

        return back()->with('status', 'Page settings saved.');
    }

    public function destroy(Page $page)
    {
        if ($page->is_system) {
            return back()->with('status', 'System pages cannot be deleted.');
        }
        $page->delete();
        Audit::log('cms.page.deleted', $page);

        return redirect()->route('cms.pages.index')->with('status', 'Page deleted.');
    }

    // ---- Sections ------------------------------------------------------

    public function sectionStore(Request $request, Page $page, FileUploadService $uploads)
    {
        $data = $this->validateSection($request);
        $section = new PageSection(['page_id' => $page->id]);
        $this->fillSection($section, $request, $data, $uploads);
        $section->sort_order = ($page->sections()->max('sort_order') ?? -1) + 1;
        $section->save();
        Audit::log('cms.section.created', $section);

        return back()->with('status', 'Section added.');
    }

    public function sectionUpdate(Request $request, PageSection $section, FileUploadService $uploads)
    {
        $data = $this->validateSection($request);
        $this->fillSection($section, $request, $data, $uploads);
        $section->save();
        Audit::log('cms.section.updated', $section);

        return back()->with('status', 'Section updated.');
    }

    public function sectionDestroy(PageSection $section)
    {
        $section->delete();

        return back()->with('status', 'Section removed.');
    }

    public function sectionToggle(PageSection $section)
    {
        $section->update(['is_active' => ! $section->is_active]);

        return back()->with('status', $section->is_active ? 'Section shown.' : 'Section hidden.');
    }

    /** Persist a new section order: expects ids[] in the desired order. */
    public function sectionReorder(Request $request, Page $page)
    {
        $ids = $request->validate(['ids' => ['required', 'array'], 'ids.*' => ['integer']])['ids'];
        foreach (array_values($ids) as $i => $id) {
            PageSection::where('page_id', $page->id)->where('id', $id)->update(['sort_order' => $i]);
        }

        return response()->json(['ok' => true]);
    }

    // ---- helpers -------------------------------------------------------

    protected function validatePage(Request $request, ?Page $page = null): array
    {
        $slugRule = $page ? Rule::unique('pages', 'slug')->ignore($page->id) : 'unique:pages,slug';

        return $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'slug' => ['nullable', 'string', 'max:120', 'regex:/^[a-z0-9\-]+$/', $slugRule],
            'template' => ['nullable', 'string', 'max:40'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'meta_title' => ['nullable', 'string', 'max:180'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'meta_keywords' => ['nullable', 'string', 'max:320'],
            'og_image' => ['nullable', 'string', 'max:255'],
            'schema' => ['nullable', 'string'],
            'noindex' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);
    }

    protected function payload(array $data): array
    {
        $schema = null;
        if (! empty($data['schema'])) {
            $decoded = json_decode($data['schema'], true);
            $schema = json_last_error() === JSON_ERROR_NONE ? $decoded : null;
        }

        return [
            'name' => $data['name'],
            'slug' => $data['slug'] ?: Str::slug($data['name']),
            'template' => $data['template'] ?? 'default',
            'status' => $data['status'],
            'meta_title' => $data['meta_title'] ?? null,
            'meta_description' => $data['meta_description'] ?? null,
            'meta_keywords' => $data['meta_keywords'] ?? null,
            'og_image' => $data['og_image'] ?? null,
            'schema' => $schema,
            'noindex' => (bool) ($data['noindex'] ?? false),
            'sort_order' => (int) ($data['sort_order'] ?? 0),
        ];
    }

    protected function validateSection(Request $request): array
    {
        return $request->validate([
            'type' => ['required', Rule::in(array_keys(self::SECTION_TYPES))],
            'key' => ['nullable', 'string', 'max:60'],
            'eyebrow' => ['nullable', 'string', 'max:160'],
            'heading' => ['nullable', 'string', 'max:255'],
            'subheading' => ['nullable', 'string', 'max:500'],
            'body' => ['nullable', 'string'],
            'media_url' => ['nullable', 'string', 'max:255'],
            'media_file' => ['nullable', 'image', 'max:10240'],
            'data' => ['nullable', 'string'],   // JSON
            'is_active' => ['nullable', 'boolean'],
        ]);
    }

    protected function fillSection(PageSection $section, Request $request, array $data, FileUploadService $uploads): void
    {
        $json = null;
        if (! empty($data['data'])) {
            $decoded = json_decode($data['data'], true);
            $json = json_last_error() === JSON_ERROR_NONE ? $decoded : null;
        }

        $mediaUrl = $data['media_url'] ?? $section->media_url;
        if ($request->hasFile('media_file')) {
            $uploads->deleteCloud($section->media_url);
            $mediaUrl = $uploads->storeCloud($request->file('media_file'), 'image');
        }

        $section->fill([
            'type' => $data['type'],
            'key' => $data['key'] ?? null,
            'eyebrow' => $data['eyebrow'] ?? null,
            'heading' => $data['heading'] ?? null,
            'subheading' => $data['subheading'] ?? null,
            'body' => $data['body'] ?? null,
            'media_url' => $mediaUrl,
            'data' => $json,
            'is_active' => (bool) ($data['is_active'] ?? $section->is_active ?? true),
        ]);
    }
}
