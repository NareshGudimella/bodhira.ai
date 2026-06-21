<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Don't set on file downloads (let the file type drive headers)
        if (str_starts_with($response->headers->get('Content-Type', ''), 'application/octet-stream')) {
            return $response;
        }

        $headers = [
            'X-Content-Type-Options' => 'nosniff',
            'X-Frame-Options' => 'SAMEORIGIN',
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
            'Permissions-Policy' => 'camera=(), microphone=(), geolocation=()',
            'X-XSS-Protection' => '0',
        ];

        if ($request->secure() || ! app()->environment('local')) {
            $headers['Strict-Transport-Security'] = 'max-age=31536000; includeSubDomains';
        }

        // CSP — permissive enough for: Tailwind CDN, Alpine.js (jsDelivr) +
        // Font Awesome (cdnjs) used by the admin studio, Razorpay checkout,
        // public sample media, and embedded iframes for PDFs.
        $headers['Content-Security-Policy'] =
            "default-src 'self'; ".
            "img-src 'self' data: blob: https:; ".
            "media-src 'self' blob: https:; ".
            "font-src 'self' data: https://fonts.gstatic.com https://cdnjs.cloudflare.com; ".
            "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdn.tailwindcss.com https://cdnjs.cloudflare.com; ".
            "script-src 'self' 'unsafe-inline' https://cdn.tailwindcss.com https://cdn.jsdelivr.net https://checkout.razorpay.com https://www.googletagmanager.com https://www.google-analytics.com https://connect.facebook.net; ".
            "connect-src 'self' https://api.razorpay.com https://www.google-analytics.com https://*.google-analytics.com https://www.googletagmanager.com; ".
            "frame-src 'self' https: https://api.razorpay.com; ".
            "object-src 'none'; ".
            "base-uri 'self'; ".
            "form-action 'self' https://api.razorpay.com https://checkout.stripe.com";

        foreach ($headers as $key => $value) {
            if (! $response->headers->has($key)) {
                $response->headers->set($key, $value);
            }
        }

        return $response;
    }
}
