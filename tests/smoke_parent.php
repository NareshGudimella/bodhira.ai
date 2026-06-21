<?php
/** Smoke test for the Parent web flow + SPA-mode API session auth. */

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
    $ctx = stream_context_create([
        'http' => [
            'method' => $method, 'header' => implode("\r\n", $headers),
            'content' => $body, 'ignore_errors' => true,
            'follow_location' => 0, 'max_redirects' => 0, 'timeout' => 45,
        ],
    ]);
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

echo "===== 1. Login as PARENT =====\n";
$r = http('GET', "$base/login", $cookies);
$csrf = extractCsrf($r['body']);
$payload = http_build_query(['_token' => $csrf, 'identifier' => 'parent@bodhira.test', 'password' => 'password']);
$r = http('POST', "$base/login", $cookies, [
    'headers' => ['Content-Type: application/x-www-form-urlencoded', 'Content-Length: ' . strlen($payload)],
    'body' => $payload,
]);
echo "HTTP {$r['status']}\n";
foreach ($r['headers'] as $h) if (stripos($h, 'location:') === 0) echo "  -> " . trim($h) . "\n";
if ($r['status'] !== 302) { echo substr($r['body'], 0, 500); exit(1); }

echo "\n===== 2. GET /parent (dashboard) =====\n";
$r = http('GET', "$base/parent", $cookies);
echo "HTTP {$r['status']}\n";
expect($r['body'], ['Suresh', 'Rahul Verma', 'ATTENDANCE', 'AVG SCORE', 'LESSONS DONE', 'PENDING']);

echo "\n===== 3. GET /parent/children/4 (child overview, Rahul = id 4) =====\n";
$r = http('GET', "$base/parent/children/4", $cookies);
echo "HTTP {$r['status']}\n";
expect($r['body'], ['Rahul Verma', 'At a Glance', 'Recent Lessons', 'Recent Quiz Scores']);

echo "\n===== 4. GET /parent/children/4/attendance =====\n";
$r = http('GET', "$base/parent/children/4/attendance", $cookies);
echo "HTTP {$r['status']}\n";
expect($r['body'], ['Attendance', 'PRESENT', 'ABSENT', 'Daily Log']);

echo "\n===== 5. GET /parent/children/4/performance =====\n";
$r = http('GET', "$base/parent/children/4/performance", $cookies);
echo "HTTP {$r['status']}\n";
expect($r['body'], ['Performance', 'OVERALL AVERAGE', 'Subject Performance']);

echo "\n===== 6. GET /parent/children/4/assignments =====\n";
$r = http('GET', "$base/parent/children/4/assignments", $cookies);
echo "HTTP {$r['status']}\n";
expect($r['body'], ['Assignments', 'Chapter 1 Practice Sheet', 'TOTAL', 'PENDING']);

echo "\n===== 7. SPA-mode API: GET /api/v1/parent/home =====\n";
$xsrf = urldecode($cookies['XSRF-TOKEN'] ?? '');
$r = http('GET', "$base/api/v1/parent/home", $cookies, [
    'headers' => [
        'Accept: application/json',
        'X-Requested-With: XMLHttpRequest',
        'X-XSRF-TOKEN: ' . $xsrf,
        'Referer: ' . $base . '/parent',
    ],
]);
echo "HTTP {$r['status']}\n";
$j = json_decode($r['body'], true);
echo "  success: " . var_export($j['success'] ?? null, true) . "\n";
echo "  children_count: " . ($j['data']['parent']['children_count'] ?? 'NA') . "\n";
echo "  first_child: " . ($j['data']['children'][0]['name'] ?? 'NA') . "\n";

echo "\n===== 8. SPA-mode API: GET /api/v1/parent/children/4/performance =====\n";
$r = http('GET', "$base/api/v1/parent/children/4/performance", $cookies, [
    'headers' => [
        'Accept: application/json',
        'X-Requested-With: XMLHttpRequest',
        'X-XSRF-TOKEN: ' . $xsrf,
        'Referer: ' . $base . '/parent',
    ],
]);
echo "HTTP {$r['status']}\n";
$j = json_decode($r['body'], true);
echo "  overall_avg: " . ($j['data']['overall_avg'] ?? 'NA') . "\n";
echo "  subjects: " . count($j['data']['by_subject'] ?? []) . "\n";

echo "\n===== 9. Access control: parent tries OTHER student's data (expect 403) =====\n";
// Linked is student id 4 (Rahul). Try fetching teacher id 3 — should be denied.
$r = http('GET', "$base/parent/children/3", $cookies);
echo "HTTP {$r['status']} (expected 403)\n";

echo "\n===== 10. Auth boundary: student tries /parent (expect 403) =====\n";
$cookies = [];
$r = http('GET', "$base/login", $cookies);
$csrf = extractCsrf($r['body']);
$payload = http_build_query(['_token' => $csrf, 'identifier' => 'student@bodhira.test', 'password' => 'password']);
http('POST', "$base/login", $cookies, [
    'headers' => ['Content-Type: application/x-www-form-urlencoded', 'Content-Length: ' . strlen($payload)],
    'body' => $payload,
]);
$r = http('GET', "$base/parent", $cookies);
echo "HTTP {$r['status']} (expected 403)\n";

echo "\n✅ parent smoke test finished\n";
