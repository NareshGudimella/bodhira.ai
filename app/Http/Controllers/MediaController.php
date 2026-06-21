<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;

/**
 * Stream user-uploaded media (videos, PDFs, images) with HTTP Range support.
 *
 * PHP's built-in dev server (`php -S`) cannot serve static files with Range
 * requests — it always returns HTTP 200 with the full body, which breaks
 * HTML5 <video> scrubbing in some browsers. Symfony's BinaryFileResponse
 * handles Range natively, so we proxy uploads through this controller.
 *
 * In production behind Apache / Nginx this path still works fine and adds
 * predictable cache-control headers.
 */
class MediaController extends Controller
{
    public function stream(Request $request, string $path)
    {
        $disk = Storage::disk('public');
        abort_unless($disk->exists($path), 404);

        $absPath = $disk->path($path);
        $mime = $disk->mimeType($path) ?: 'application/octet-stream';

        $response = new BinaryFileResponse($absPath);
        $response->headers->set('Content-Type', $mime);
        $response->headers->set('Accept-Ranges', 'bytes');
        $response->headers->set('Cache-Control', 'public, max-age=86400');
        $response->setContentDisposition(
            ResponseHeaderBag::DISPOSITION_INLINE,
            basename($path)
        );

        // Symfony processes the Range request header inside prepare(), so
        // calling it before returning ensures 206 Partial Content responses.
        return $response->prepare($request);
    }
}
