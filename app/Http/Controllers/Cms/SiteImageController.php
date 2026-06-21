<?php

namespace App\Http\Controllers\Cms;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Support\Audit;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\File;

/**
 * Site Image Manager — lets an authorised user replace the website's images in
 * place, without touching the markup. The original design's
 * `asset('assets/img/...')` calls are untouched; swapping the file behind a
 * path swaps it everywhere it appears. The first replacement backs up the
 * original to storage/app/asset-backups/... so it can be restored 1-click.
 *
 * Access (see the `manage-site-images` gate):
 *  - Super Admin       → curated "Main images" + full folder browser.
 *  - Content Manager   → curated "Main images" ONLY (cannot touch other files).
 */
class SiteImageController extends Controller
{
    /** Web-root-relative base directory that holds all theme images. */
    protected const BASE = 'assets/img';

    protected const EXTS = ['png', 'jpg', 'jpeg', 'gif', 'webp', 'svg'];

    /**
     * The curated "main" images of the public site, grouped for display.
     * Paths are web-root relative. Entries pointing at a missing file are
     * skipped automatically, so this list is safe to extend.
     */
    protected const MAIN = [
        'Brand' => [
            ['path' => 'assets/img/logo/bodhira-logo-light.png', 'label' => 'Logo (header — light, on maroon)'],
            ['path' => 'assets/img/logo/bodhira-logo.png', 'label' => 'Logo (dark variant)'],
            ['path' => 'assets/img/favicon.png', 'label' => 'Favicon'],
        ],
        'Hero' => [
            ['path' => 'assets/img/portrait-happy-cute-little-indian-260nw-2542824705.jpg', 'label' => 'Hero image'],
            ['path' => 'assets/img/images/hero-author-1.png', 'label' => 'Hero avatar 1'],
            ['path' => 'assets/img/images/hero-author-2.png', 'label' => 'Hero avatar 2'],
            ['path' => 'assets/img/images/hero-author-3.png', 'label' => 'Hero avatar 3'],
            ['path' => 'assets/img/images/hero-author-4.png', 'label' => 'Hero avatar 4'],
        ],
        'About & Promo' => [
            ['path' => 'assets/img/images/about-img-1.jpg', 'label' => 'About image 1'],
            ['path' => 'assets/img/images/about-img-2.jpg', 'label' => 'About image 2'],
            ['path' => 'assets/img/images/promo-img-1.png', 'label' => 'Promo image 1'],
            ['path' => 'assets/img/images/promo-img-2.png', 'label' => 'Promo image 2'],
            ['path' => 'assets/img/images/promo-img-3.png', 'label' => 'Promo image 3'],
            ['path' => 'assets/img/images/req-photo.jpg', 'label' => '"Set Up Your School" photo'],
        ],
        'Content & Courses' => [
            ['path' => 'assets/img/images/content-img-1.png', 'label' => 'Content image 1'],
            ['path' => 'assets/img/images/content-img-2.png', 'label' => 'Content image 2'],
            ['path' => 'assets/img/images/content-img-3.png', 'label' => 'Content image 3'],
            ['path' => 'assets/img/images/course-img-1.png', 'label' => 'Course image 1'],
            ['path' => 'assets/img/images/course-img-2.png', 'label' => 'Course image 2'],
            ['path' => 'assets/img/images/course-img-3.png', 'label' => 'Course image 3'],
        ],
        'Team' => [
            ['path' => 'assets/img/team/team-1.png', 'label' => 'Team member 1'],
            ['path' => 'assets/img/team/team-2.png', 'label' => 'Team member 2'],
            ['path' => 'assets/img/team/team-3.png', 'label' => 'Team member 3'],
            ['path' => 'assets/img/team/team-4.png', 'label' => 'Team member 4'],
        ],
        'Footer' => [
            ['path' => 'assets/img/images/footer-post-1.png', 'label' => 'Footer post 1'],
            ['path' => 'assets/img/images/footer-post-2.png', 'label' => 'Footer post 2'],
        ],
    ];

    /** Curated site videos (web-root relative), replaceable via the manager. */
    protected const VIDEOS = [
        ['path' => 'assets/Nationalism_of_india_Chapter_01_v01 (1).mp4', 'label' => 'Home — "About" demo video', 'rec' => 'MP4 · 1280×720 (16:9) · keep under ~50 MB'],
    ];

    protected function baseAbs(): string
    {
        return public_path(self::BASE);
    }

    protected function backupRoot(): string
    {
        return storage_path('app/asset-backups');
    }

    protected function canBrowseAll(Request $request): bool
    {
        return $request->user()?->role === Role::SuperAdmin;
    }

    public function index(Request $request)
    {
        $base = $this->baseAbs();
        abort_unless(is_dir($base), 500, 'assets/img directory not found.');

        // Curated "main images", grouped, skipping any whose file is missing.
        $main = collect(self::MAIN)->map(function ($items) {
            return collect($items)
                ->filter(fn ($i) => is_file(public_path($i['path'])))
                ->map(fn ($i) => $this->describe($i['path'], $i['label']))
                ->values();
        })->filter(fn ($group) => $group->isNotEmpty());

        $videos = collect(self::VIDEOS)
            ->filter(fn ($v) => is_file(public_path($v['path'])))
            ->map(fn ($v) => $this->describeVideo($v['path'], $v['label'], $v['rec'] ?? null))
            ->values();

        $data = [
            'main' => $main,
            'videos' => $videos,
            'canBrowseAll' => $this->canBrowseAll($request),
            'folders' => collect(),
            'counts' => [],
            'active' => '',
            'images' => null,
        ];

        // Full folder browser — super admins only.
        if ($data['canBrowseAll']) {
            $data = array_merge($data, $this->folderBrowser($request, $base));
        }

        return view('cms.images.index', $data);
    }

    public function replace(Request $request)
    {
        $request->validate([
            'path' => ['required', 'string'],
            'image' => ['required', 'image', 'max:10240'],
        ]);

        $abs = $this->resolveExisting($request, $request->input('path'));
        $rel = $this->relFromAbs($abs);

        // Back up the original once.
        $backup = $this->backupRoot().'/'.$rel;
        if (! is_file($backup)) {
            File::ensureDirectoryExists(dirname($backup));
            File::copy($abs, $backup);
        }

        // Overwrite in place, preserving the original filename + extension so
        // every existing reference keeps working.
        $request->file('image')->move(dirname($abs), basename($abs));

        Audit::log('cms.image.replaced', null, ['path' => $rel]);

        return back()->with('status', "Replaced {$rel}. The new image is now live across the site.");
    }

    public function restore(Request $request)
    {
        $request->validate(['path' => ['required', 'string']]);

        $abs = $this->resolveExisting($request, $request->input('path'), allowMissing: true);
        $rel = $this->relFromAbs($abs);
        $backup = $this->backupRoot().'/'.$rel;

        abort_unless(is_file($backup), 404, 'No original backup exists for this image.');

        File::copy($backup, $abs);
        File::delete($backup);

        Audit::log('cms.image.restored', null, ['path' => $rel]);

        return back()->with('status', "Restored the original {$rel}.");
    }

    // ---- internals ----------------------------------------------------

    /** Build the metadata object the view renders for one image. */
    protected function describe(string $rel, ?string $label = null): object
    {
        $abs = public_path($rel);
        [$w, $h] = @getimagesize($abs) ?: [null, null];
        $ver = is_file($abs) ? filemtime($abs) : null;   // cache-buster so replacements show instantly

        return (object) [
            'name' => basename($rel),
            'label' => $label,
            'rel' => str_replace('\\', '/', $rel),
            'url' => asset($rel).($ver ? '?v='.$ver : ''),
            'size' => is_file($abs) ? filesize($abs) : 0,
            'width' => $w,
            'height' => $h,
            'has_backup' => is_file($this->backupRoot().'/'.$rel),
        ];
    }

    /** Metadata object for one site video. */
    protected function describeVideo(string $rel, ?string $label = null, ?string $rec = null): object
    {
        $abs = public_path($rel);
        $ver = is_file($abs) ? filemtime($abs) : null;
        // Encode each path segment so filenames with spaces still load.
        $encoded = implode('/', array_map('rawurlencode', explode('/', str_replace('\\', '/', $rel))));

        return (object) [
            'name' => basename($rel),
            'label' => $label,
            'rec' => $rec,
            'rel' => str_replace('\\', '/', $rel),
            'url' => asset($encoded).($ver ? '?v='.$ver : ''),
            'size' => is_file($abs) ? filesize($abs) : 0,
            'has_backup' => is_file($this->backupRoot().'/'.$rel),
        ];
    }

    /** Replace a curated site video in place (backs up the original once). */
    public function replaceVideo(Request $request)
    {
        $request->validate([
            'path' => ['required', 'string'],
            'video' => ['required', 'file', 'mimetypes:video/mp4,video/webm,video/ogg', 'max:153600'],
        ]);

        $path = str_replace('\\', '/', ltrim($request->input('path'), '/'));
        abort_unless(in_array($path, array_column(self::VIDEOS, 'path'), true), 403, 'Unknown video slot.');

        $abs = public_path($path);
        abort_unless(is_file($abs), 404, 'Video not found.');

        $backup = $this->backupRoot().'/'.$path;
        if (! is_file($backup)) {
            File::ensureDirectoryExists(dirname($backup));
            File::copy($abs, $backup);
        }

        $request->file('video')->move(dirname($abs), basename($abs));

        Audit::log('cms.video.replaced', null, ['path' => $path]);

        return back()->with('status', "Replaced video. It is now live across the site.");
    }

    /** Folder navigation + paginated file grid (super admin only). */
    protected function folderBrowser(Request $request, string $base): array
    {
        $folders = collect([''])
            ->merge(collect(File::directories($base))
                ->flatMap(fn ($d) => array_merge([$d], File::directories($d))))
            ->map(fn ($abs) => $abs === '' ? '' : ltrim(str_replace($base, '', $abs), '/\\'))
            ->map(fn ($rel) => str_replace('\\', '/', $rel))
            ->unique()->sort()->values();

        $active = $this->safeRelDir((string) $request->query('folder', ''));
        $dirAbs = $active === '' ? $base : $base.'/'.$active;

        $files = collect(is_dir($dirAbs) ? File::files($dirAbs) : [])
            ->filter(fn ($f) => in_array(strtolower($f->getExtension()), self::EXTS, true))
            ->map(fn ($f) => $this->describe(self::BASE.'/'.($active === '' ? '' : $active.'/').$f->getFilename()))
            ->sortBy('name')->values();

        $page = max(1, (int) $request->query('page', 1));
        $perPage = 24;
        $images = new LengthAwarePaginator(
            $files->forPage($page, $perPage)->values(),
            $files->count(), $perPage, $page,
            ['path' => route('cms.images.index'), 'query' => $request->query()]
        );

        $counts = [];
        foreach ($folders as $rel) {
            $abs = $rel === '' ? $base : $base.'/'.$rel;
            $counts[$rel] = collect(is_dir($abs) ? File::files($abs) : [])
                ->filter(fn ($f) => in_array(strtolower($f->getExtension()), self::EXTS, true))->count();
        }

        return compact('folders', 'counts', 'active', 'images');
    }

    /** Flat list of allowed main-image paths (for access checks). */
    protected function mainPaths(): array
    {
        return collect(self::MAIN)->flatten(1)->pluck('path')->all();
    }

    protected function safeRelDir(string $rel): string
    {
        $rel = str_replace('\\', '/', trim($rel, '/'));
        if ($rel === '' || str_contains($rel, '..')) {
            return '';
        }
        $abs = realpath($this->baseAbs().'/'.$rel);

        return ($abs && is_dir($abs) && str_starts_with($abs, realpath($this->baseAbs()))) ? $rel : '';
    }

    /**
     * Resolve a posted web-relative path to a safe absolute path inside the
     * image base. Content Managers are additionally restricted to the curated
     * main-image set.
     */
    protected function resolveExisting(Request $request, string $path, bool $allowMissing = false): string
    {
        $path = str_replace('\\', '/', ltrim($path, '/'));
        abort_unless(str_starts_with($path, self::BASE.'/'), 422, 'Path must be inside '.self::BASE.'.');
        abort_if(str_contains($path, '..'), 422, 'Invalid path.');

        // Non-super users may only touch curated main images.
        if (! $this->canBrowseAll($request)) {
            abort_unless(in_array($path, $this->mainPaths(), true), 403, 'You can only edit the main site images.');
        }

        $abs = public_path($path);
        $baseReal = realpath($this->baseAbs());
        $dirReal = realpath(dirname($abs));

        abort_unless($dirReal && str_starts_with($dirReal, $baseReal), 422, 'Path escapes the image directory.');
        abort_unless($allowMissing || is_file($abs), 404, 'Image not found.');

        return $abs;
    }

    protected function relFromAbs(string $abs): string
    {
        return str_replace('\\', '/', ltrim(str_replace(public_path(), '', $abs), '/\\'));
    }
}
