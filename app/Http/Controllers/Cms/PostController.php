<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Cms\BlogCategory;
use App\Models\Cms\BlogPost;
use App\Models\Cms\Tag;
use App\Services\FileUploadService;
use App\Support\Audit;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $posts = BlogPost::with(['category', 'author'])
            ->when($request->query('status'), fn ($q, $s) => $q->where('status', $s))
            ->when($request->query('category'), fn ($q, $slug) => $q->whereHas('category', fn ($c) => $c->where('slug', $slug)))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('cms.posts.index', compact('posts'));
    }

    public function create()
    {
        return view('cms.posts.form', [
            'post' => null,
            'categories' => BlogCategory::orderBy('name')->get(),
            'allTags' => Tag::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request, FileUploadService $uploads)
    {
        $data = $this->validatePost($request);
        $post = new BlogPost(['author_id' => $request->user()->id]);
        $this->fill($post, $request, $data, $uploads);
        $post->save();
        $this->syncTags($post, $request->input('tags', ''));
        Audit::log('cms.post.created', $post);

        return redirect()->route('cms.posts.index')->with('status', 'Post saved.');
    }

    public function edit(BlogPost $post)
    {
        $post->load('tags');

        return view('cms.posts.form', [
            'post' => $post,
            'categories' => BlogCategory::orderBy('name')->get(),
            'allTags' => Tag::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, BlogPost $post, FileUploadService $uploads)
    {
        $data = $this->validatePost($request, $post);
        $this->fill($post, $request, $data, $uploads);
        $post->save();
        $this->syncTags($post, $request->input('tags', ''));
        Audit::log('cms.post.updated', $post);

        return redirect()->route('cms.posts.index')->with('status', 'Post updated.');
    }

    public function destroy(BlogPost $post)
    {
        $post->delete();
        Audit::log('cms.post.deleted', $post);

        return back()->with('status', 'Post deleted.');
    }

    protected function validatePost(Request $request, ?BlogPost $post = null): array
    {
        $slugRule = $post ? Rule::unique('blog_posts', 'slug')->ignore($post->id) : 'unique:blog_posts,slug';

        return $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:220', 'regex:/^[a-z0-9\-]+$/', $slugRule],
            'blog_category_id' => ['nullable', 'exists:blog_categories,id'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['nullable', 'string'],
            'cover_image_url' => ['nullable', 'string', 'max:255'],
            'cover_file' => ['nullable', 'image', 'max:10240'],
            'status' => ['required', Rule::in(['draft', 'scheduled', 'published'])],
            'published_at' => ['nullable', 'date'],
            'is_featured' => ['nullable', 'boolean'],
            'reading_minutes' => ['nullable', 'integer', 'min:0', 'max:240'],
            'meta_title' => ['nullable', 'string', 'max:180'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'og_image' => ['nullable', 'string', 'max:255'],
            'tags' => ['nullable', 'string'],
        ]);
    }

    protected function fill(BlogPost $post, Request $request, array $data, FileUploadService $uploads): void
    {
        $cover = $data['cover_image_url'] ?? $post->cover_image_url;
        if ($request->hasFile('cover_file')) {
            $uploads->deleteCloud($post->cover_image_url);
            $cover = $uploads->storeCloud($request->file('cover_file'), 'image');
        }

        // Published with no explicit date → now. Scheduled keeps the future date.
        $publishedAt = $data['published_at'] ?? null;
        if ($data['status'] === 'published' && ! $publishedAt) {
            $publishedAt = now();
        }

        $post->fill([
            'title' => $data['title'],
            'slug' => $data['slug'] ?: Str::slug($data['title']),
            'blog_category_id' => $data['blog_category_id'] ?? null,
            'excerpt' => $data['excerpt'] ?? null,
            'body' => $data['body'] ?? null,
            'cover_image_url' => $cover,
            'status' => $data['status'],
            'published_at' => $publishedAt,
            'is_featured' => (bool) ($data['is_featured'] ?? false),
            'reading_minutes' => (int) ($data['reading_minutes'] ?? 0),
            'meta_title' => $data['meta_title'] ?? null,
            'meta_description' => $data['meta_description'] ?? null,
            'og_image' => $data['og_image'] ?? null,
        ]);
    }

    protected function syncTags(BlogPost $post, string $raw): void
    {
        $ids = collect(explode(',', $raw))
            ->map(fn ($t) => trim($t))
            ->filter()
            ->unique()
            ->map(function ($name) {
                return Tag::firstOrCreate(['slug' => Str::slug($name)], ['name' => $name])->id;
            })
            ->all();

        $post->tags()->sync($ids);
    }
}
