<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

/**
 * Thin client for the VdoCipher API (secure DRM video hosting).
 *
 * @see https://www.vdocipher.com/docs/swagger/
 */
class VdoCipherService
{
    private const BASE = 'https://dev.vdocipher.com/api';

    private ?string $secret;

    public function __construct(?string $secret = null)
    {
        $this->secret = $secret ?: config('services.vdocipher.api_secret');
    }

    public function configured(): bool
    {
        return ! empty($this->secret);
    }

    private function request()
    {
        return Http::withHeaders([
            'Authorization' => 'Apisecret '.$this->secret,
            'Accept' => 'application/json',
        ])->acceptJson()->timeout(15);
    }

    /**
     * Generate a short-lived playback OTP + playbackInfo for a video.
     * Returns ['otp' => ..., 'playbackInfo' => ...] or [] on failure.
     */
    public function otp(string $videoId, int $ttl = 300, ?string $watermark = null): array
    {
        if (! $this->configured()) {
            return [];
        }

        $payload = ['ttl' => $ttl];

        // Dynamic moving watermark — included in any screenshot/recording.
        // Per-request text (e.g. the viewer's email/IP) takes precedence over the config default.
        $text = $watermark ?? (string) config('services.vdocipher.watermark');
        if ($text !== '') {
            $payload['annotate'] = json_encode([[
                'type' => 'rtext',
                'text' => $text,
                'alpha' => '0.50',
                'color' => '0xFFFFFF',
                'size' => '16',
                'interval' => '8000',
            ]]);
        }

        $res = $this->request()->post(self::BASE."/videos/{$videoId}/otp", $payload);

        if (! $res->successful() || ! $res->json('otp')) {
            return [];
        }

        return [
            'otp' => $res->json('otp'),
            'playbackInfo' => $res->json('playbackInfo'),
        ];
    }

    /** Fetch video metadata (title, status, length, posters). Returns [] on failure. */
    public function info(string $videoId): array
    {
        if (! $this->configured()) {
            return [];
        }

        $res = $this->request()->get(self::BASE."/videos/{$videoId}");

        return $res->successful() ? (array) $res->json() : [];
    }
}
