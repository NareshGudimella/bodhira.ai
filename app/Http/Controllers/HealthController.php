<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Throwable;

class HealthController extends Controller
{
    public function check(): JsonResponse
    {
        $checks = [];
        $allOk = true;

        // DB
        try {
            $start = microtime(true);
            DB::select('SELECT 1');
            $checks['db'] = [
                'status' => 'ok',
                'latency_ms' => round((microtime(true) - $start) * 1000, 1),
            ];
        } catch (Throwable $e) {
            $checks['db'] = ['status' => 'down', 'error' => $e->getMessage()];
            $allOk = false;
        }

        // Cache
        try {
            $key = 'health:'.bin2hex(random_bytes(4));
            Cache::put($key, '1', 5);
            $ok = Cache::get($key) === '1';
            Cache::forget($key);
            $checks['cache'] = ['status' => $ok ? 'ok' : 'degraded', 'driver' => config('cache.default')];
            if (! $ok) $allOk = false;
        } catch (Throwable $e) {
            $checks['cache'] = ['status' => 'down', 'error' => $e->getMessage()];
            $allOk = false;
        }

        $payload = [
            'status' => $allOk ? 'ok' : 'degraded',
            'app' => config('app.name'),
            'environment' => app()->environment(),
            'version' => app()->version(),
            'checks' => $checks,
            'time' => now()->toIso8601String(),
        ];

        return response()->json($payload, $allOk ? 200 : 503);
    }
}
