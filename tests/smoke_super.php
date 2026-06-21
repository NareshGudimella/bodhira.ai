<?php
/** Smoke test for the Super Admin web flow + SPA-mode API. */

$base = 'http://127.0.0.1:8000';
$cookies = [];

function http(string $method, string $url, array &$cookies, array $opts = []): array {
    $headers = $opts['headers'] ?? [];
    $body = $opts['body'] ?? null;
    if (! empty($cookies)) {
        $pairs = [];
        foreach ($cookies as $k => $v) $pairs[] = "$k=$v";
        $headers[] = 'Cookie: ' . implode('; ', $pairs);
    }
    $ctx = stream_context_create(['http' => [
        'method' => $method, 'header' => implode("\r\n", $headers),
        'content' => $body, 'ignore_errors' => true,
        'follow_location' => 0, 'max_redirects' => 0, 'timeout' => 45,
    ]]);
    $resp = @file_get_contents($url, false, $ctx);
    if ($resp === false) return ['status' => 0, 'body' => '', 'headers' => []];
    $rawHeaders = $http_response_header ?? [];
    $status = 0;
    foreach ($rawHeaders as $h) {
        if (preg_match('#HTTP/[\d.]+ (\d+)#', $h, $m)) $status = (int) $m[1];
        if (stripos($h, 'set-cookie:') === 0) {
            $parts = explode(';', substr($h, 11));
            $kv = explode('=', trim($parts[0]), 2);
            if (count($kv) === 2) $cookies[$kv[0]] = $kv[1];
        }
    }
    return ['status' => $status, 'body' => $resp, 'headers' => $rawHeaders];
}

function expect(string $body, array $needles): void {
    foreach ($needles as $n) {
        echo (str_contains($body, $n) ? "  ✓ " : "  ✗ MISSING: ") . "$n\n";
    }
}
function extractCsrf(string $body): ?string {
    if (preg_match('#name="_token" value="([^"]+)"#', $body, $m)) return $m[1];
    return null;
}

echo "===== 1. Login as SUPER ADMIN =====\n";
$r = http('GET', "$base/login", $cookies);
$csrf = extractCsrf($r['body']);
$payload = http_build_query(['_token' => $csrf, 'identifier' => 'super@bodhira.test', 'password' => 'password']);
$r = http('POST', "$base/login", $cookies, [
    'headers' => ['Content-Type: application/x-www-form-urlencoded', 'Content-Length: ' . strlen($payload)],
    'body' => $payload,
]);
echo "HTTP {$r['status']}\n";
foreach ($r['headers'] as $h) if (stripos($h, 'location:') === 0) echo "  -> " . trim($h) . "\n";
if ($r['status'] !== 302) { echo substr($r['body'], 0, 500); exit(1); }

echo "\n===== 2. GET /super (dashboard) =====\n";
$r = http('GET', "$base/super", $cookies);
echo "HTTP {$r['status']}\n";
expect($r['body'], ['Platform Overview', 'SCHOOLS', 'USERS', 'MRR', 'ARR', 'Top Schools', 'Bodhira Demo School', 'Platform Growth']);

echo "\n===== 3. GET /super/schools =====\n";
$r = http('GET', "$base/super/schools", $cookies);
echo "HTTP {$r['status']}\n";
expect($r['body'], ['Bodhira Demo School', 'Sunrise International', 'Greenwood High', 'Deactivate']);

echo "\n===== 4. GET /super/schools?plan=pro (filter) =====\n";
$r = http('GET', "$base/super/schools?plan=pro", $cookies);
expect($r['body'], ['Bodhira Demo School', 'Ravindra Public', 'New Horizons']);

echo "\n===== 5. GET /super/schools/1 =====\n";
$r = http('GET', "$base/super/schools/1", $cookies);
echo "HTTP {$r['status']}\n";
expect($r['body'], ['Bodhira Demo School', 'School Admins', 'CONTACT', 'BILLING', 'MRR CONTRIB']);

echo "\n===== 6. GET /super/schools/create =====\n";
$r = http('GET', "$base/super/schools/create", $cookies);
echo "HTTP {$r['status']}\n";
expect($r['body'], ['Create School', 'SCHOOL NAME', 'PLAN', 'CITY']);

echo "\n===== 7. POST create new school =====\n";
$csrf = extractCsrf($r['body']);
$ts = time();
$payload = http_build_query([
    '_token' => $csrf,
    'name' => "Test School $ts",
    'code' => 'TST'.substr((string)$ts, -4),
    'email' => "test$ts@bodhira.demo",
    'city' => 'TestCity',
    'state' => 'TS',
    'country' => 'India',
    'plan' => 'starter',
]);
$r = http('POST', "$base/super/schools", $cookies, [
    'headers' => ['Content-Type: application/x-www-form-urlencoded', 'Content-Length: ' . strlen($payload)],
    'body' => $payload,
]);
echo "HTTP {$r['status']}\n";
foreach ($r['headers'] as $h) if (stripos($h, 'location:') === 0) echo "  -> " . trim($h) . "\n";

echo "\n===== 8. POST toggle school 1 status =====\n";
$r = http('GET', "$base/super/schools", $cookies);
$csrf = extractCsrf($r['body']);
$payload = http_build_query(['_token' => $csrf]);
$r = http('POST', "$base/super/schools/2/toggle", $cookies, [
    'headers' => ['Content-Type: application/x-www-form-urlencoded', 'Content-Length: ' . strlen($payload)],
    'body' => $payload,
]);
echo "HTTP {$r['status']}\n";

echo "\n===== 9. GET /super/users (platform-wide) =====\n";
$r = http('GET', "$base/super/users", $cookies);
echo "HTTP {$r['status']}\n";
expect($r['body'], ['Platform Users', 'Platform Super Admin', 'Anita Sharma', 'Rahul Verma']);

echo "\n===== 10. GET /super/users?role=teacher (filter) =====\n";
$r = http('GET', "$base/super/users?role=teacher", $cookies);
expect($r['body'], ['Anita Sharma']);

echo "\n===== 11. GET /super/revenue =====\n";
$r = http('GET', "$base/super/revenue", $cookies);
echo "HTTP {$r['status']}\n";
expect($r['body'], ['Revenue Overview', 'Recurring Revenue', 'Revenue by Plan', 'MRR']);

echo "\n===== 12. GET /super/ai =====\n";
$r = http('GET', "$base/super/ai", $cookies);
echo "HTTP {$r['status']}\n";
expect($r['body'], ['AI Usage Analytics', 'SESSIONS', 'MESSAGES', 'Engagement', 'Top AI Users']);

echo "\n===== 13. GET /super/health =====\n";
$r = http('GET', "$base/super/health", $cookies);
echo "HTTP {$r['status']}\n";
expect($r['body'], ['System Health', 'OVERALL STATUS', 'MySQL Database', 'Cache', 'Queue', 'Storage']);

echo "\n===== 14. SPA-mode API: GET /api/v1/super/home =====\n";
$xsrf = urldecode($cookies['XSRF-TOKEN'] ?? '');
$r = http('GET', "$base/api/v1/super/home", $cookies, [
    'headers' => ['Accept: application/json', 'X-Requested-With: XMLHttpRequest', 'X-XSRF-TOKEN: '.$xsrf, 'Referer: '.$base.'/super'],
]);
echo "HTTP {$r['status']}\n";
$j = json_decode($r['body'], true);
echo "  schools: ".($j['data']['platform']['schools_total'] ?? 'NA')."\n";
echo "  users: ".($j['data']['platform']['users_total'] ?? 'NA')."\n";
echo "  mrr: ".($j['data']['platform']['mrr'] ?? 'NA')."\n";

echo "\n===== 15. SPA-mode API: GET /api/v1/super/health =====\n";
$r = http('GET', "$base/api/v1/super/health", $cookies, [
    'headers' => ['Accept: application/json', 'X-Requested-With: XMLHttpRequest', 'X-XSRF-TOKEN: '.$xsrf, 'Referer: '.$base.'/super'],
]);
echo "HTTP {$r['status']}\n";
$j = json_decode($r['body'], true);
echo "  overall: ".($j['data']['overall'] ?? 'NA')."\n";
echo "  checks: ".count($j['data']['checks'] ?? [])."\n";

echo "\n===== 16. Auth boundary: admin tries /super (expect 403) =====\n";
$cookies = [];
$r = http('GET', "$base/login", $cookies);
$csrf = extractCsrf($r['body']);
$payload = http_build_query(['_token' => $csrf, 'identifier' => 'admin@bodhira.test', 'password' => 'password']);
http('POST', "$base/login", $cookies, [
    'headers' => ['Content-Type: application/x-www-form-urlencoded', 'Content-Length: ' . strlen($payload)],
    'body' => $payload,
]);
$r = http('GET', "$base/super", $cookies);
echo "HTTP {$r['status']} (expected 403)\n";

echo "\n✅ super admin smoke test finished\n";
