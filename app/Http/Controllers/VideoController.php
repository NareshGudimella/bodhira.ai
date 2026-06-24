<?php

namespace App\Http\Controllers;

use App\Services\VdoCipherService;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    /**
     * Return a fresh VdoCipher playback OTP for a video id.
     * Called from the front-end the moment a viewer clicks play, so OTPs stay
     * fresh and we never hit the VdoCipher API on a normal page render.
     */
    public function otp(Request $request, VdoCipherService $vdo)
    {
        $videoId = (string) $request->query('video', config('services.vdocipher.video_id'));

        // VdoCipher ids are 32 hex chars — reject anything else.
        if (! preg_match('/^[a-f0-9]{32}$/i', $videoId)) {
            return response()->json(['error' => 'invalid_video_id'], 422);
        }

        $data = $vdo->otp($videoId, 300, $this->watermarkFor($request));

        if (empty($data['otp'])) {
            return response()->json(['error' => 'unavailable'], 502);
        }

        return response()->json($data);
    }

    /**
     * Traceable watermark text: the signed-in viewer's email, otherwise the
     * visitor's IP + the time they hit play. Any screenshot carries this.
     */
    protected function watermarkFor(Request $request): string
    {
        if ($email = $request->user()?->email) {
            return $email;
        }

        return $request->ip().' · '.now()->format('d M Y H:i');
    }
}
