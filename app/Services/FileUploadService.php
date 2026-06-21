<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\File\Exception\FileException;

class FileUploadService
{
    public const ALLOWED = [
        'video' => ['mp4', 'mov', 'webm', 'mkv'],
        'pdf'   => ['pdf'],
        'image' => ['jpg', 'jpeg', 'png', 'gif', 'webp'],
        'doc'   => ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'zip'],
    ];

    public const ALLOWED_MIMES = [
        'video' => ['video/mp4', 'video/quicktime', 'video/webm', 'video/x-matroska'],
        'pdf'   => ['application/pdf'],
        'image' => ['image/jpeg', 'image/png', 'image/gif', 'image/webp'],
        'doc'   => [
            'application/pdf', 'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'application/vnd.ms-powerpoint',
            'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'text/plain', 'application/zip', 'application/x-zip-compressed',
        ],
    ];

    public const MAX_SIZE_MB = [
        'video' => 200,
        'pdf'   => 50,
        'image' => 10,
        'doc'   => 50,
    ];

    /**
     * Store an upload and return a public URL. The URL routes through Laravel's
     * MediaController so HTTP Range requests work (needed for HTML5 video
     * scrubbing under PHP's built-in dev server).
     *
     * For MP4 videos, automatically runs a "faststart" remux so the moov atom
     * sits at the front of the file — without it browsers must download the
     * whole file before they can start playback.
     */
    public function store(UploadedFile $file, string $category, string $folder): string
    {
        $this->validate($file, $category);

        $ext = strtolower($file->getClientOriginalExtension());
        $name = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)).'-'.Str::random(8).'.'.$ext;
        $path = trim($folder, '/').'/'.$name;

        Storage::disk('public')->putFileAs(dirname($path), $file, basename($path));

        // Post-process MP4s so browsers can start playback immediately.
        if ($category === 'video' && $ext === 'mp4') {
            $this->ensureFaststart($path);
        }

        return $this->publicUrl($path);
    }

    /**
     * Store an upload directly under the public web-root in a date-bucketed
     * "cloud" folder:  public_html/cloud/YYYY/MM/DD/<slug>-<rand>.<ext>
     *
     * Returns an origin-relative URL (e.g. /cloud/2026/05/12/avatar-ab12cd34.jpg)
     * that the browser serves straight from the web root — used for profile
     * photos and other directly-served images.
     */
    public function storeCloud(UploadedFile $file, string $category = 'image'): string
    {
        $this->validate($file, $category);

        $ext  = strtolower($file->getClientOriginalExtension());
        $name = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)).'-'.Str::random(8).'.'.$ext;

        $relDir = 'cloud/'.now()->format('Y/m/d');     // cloud/2026/05/12
        $absDir = public_path($relDir);                // public_html/cloud/2026/05/12

        if (! is_dir($absDir)) {
            mkdir($absDir, 0775, true);
        }

        $file->move($absDir, $name);

        return '/'.$relDir.'/'.$name;
    }

    /**
     * If the MP4 at $relativePath has its moov atom at the end (the default
     * for many recorders / YouTube downloaders), remux it so moov comes first.
     * Silently no-ops if the file is already faststart or remuxing throws.
     */
    protected function ensureFaststart(string $relativePath): void
    {
        try {
            $abs = Storage::disk('public')->path($relativePath);
            if (\App\Support\Mp4Faststart::isFaststart($abs)) {
                return;
            }
            $tmp = $abs.'.faststart.tmp';
            \App\Support\Mp4Faststart::fix($abs, $tmp);
            if (filesize($tmp) > 0) {
                @rename($tmp, $abs);
            } else {
                @unlink($tmp);
            }
        } catch (\Throwable $e) {
            // Don't fail the upload over post-processing.
            \Illuminate\Support\Facades\Log::warning('Mp4Faststart failed', [
                'path' => $relativePath,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Build a Range-aware public URL for a stored file.
     *
     * Returns a relative URL (`/media/lessons/…`) on purpose. Browsers resolve
     * it against the current page's origin, so the same row works whether the
     * user reaches the app on `127.0.0.1:8000`, `localhost:8000`, or the prod
     * host. Absolute URLs based on APP_URL caused CSP `media-src 'self'` to
     * reject the asset when origins didn't match.
     */
    public function publicUrl(string $relativePath): string
    {
        return '/media/'.ltrim($relativePath, '/');
    }

    /** Delete a previously stored /cloud/... file from the web root. */
    public function deleteCloud(?string $url): void
    {
        if (! $url) return;
        $idx = strpos($url, '/cloud/');
        if ($idx === false) return;
        $relative = ltrim(substr($url, $idx + 1), '/');   // cloud/2026/05/12/x.jpg
        $abs = public_path($relative);
        if (is_file($abs)) {
            @unlink($abs);
        }
    }

    public function delete(?string $url): void
    {
        if (! $url) return;
        // New URLs go through /media/...; old (legacy) URLs went via /storage/.
        foreach (['/media/', '/storage/'] as $prefix) {
            $idx = strpos($url, $prefix);
            if ($idx !== false) {
                $relative = substr($url, $idx + strlen($prefix));
                Storage::disk('public')->delete($relative);
                return;
            }
        }
    }

    protected function validate(UploadedFile $file, string $category): void
    {
        if (! isset(self::ALLOWED[$category])) {
            throw new FileException("Unknown upload category: {$category}");
        }

        if (! $file->isValid()) {
            throw new FileException('Uploaded file is corrupt or partial.');
        }

        $ext = strtolower($file->getClientOriginalExtension());
        if (! in_array($ext, self::ALLOWED[$category], true)) {
            throw new FileException("Extension .{$ext} not allowed for {$category}.");
        }

        $mime = $file->getMimeType();
        if ($mime && ! in_array($mime, self::ALLOWED_MIMES[$category], true)) {
            throw new FileException("MIME type {$mime} does not match a permitted {$category} type.");
        }

        $maxBytes = self::MAX_SIZE_MB[$category] * 1024 * 1024;
        if ($file->getSize() > $maxBytes) {
            throw new FileException("File exceeds ".self::MAX_SIZE_MB[$category]."MB limit.");
        }
    }
}
