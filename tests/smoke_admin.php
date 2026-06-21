<?php
/** Smoke test for the School Admin web flow + SPA-mode API. */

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
function postForm(string $base, string $path, array &$cookies, array $fields): array {
    $r = http('GET', "$base$path", $cookies);
    $csrf = extractCsrf($r['body']);
    $fields['_token'] = $csrf;
    $payload = http_build_query($fields);
    return http('POST', "$base$path", $cookies, [
        'headers' => ['Content-Type: application/x-www-form-urlencoded', 'Content-Length: ' . strlen($payload)],
        'body' => $payload,
    ]);
}

echo "===== 1. Login as ADMIN =====\n";
$r = http('GET', "$base/login", $cookies);
$csrf = extractCsrf($r['body']);
$payload = http_build_query(['_token' => $csrf, 'identifier' => 'admin@bodhira.test', 'password' => 'password']);
$r = http('POST', "$base/login", $cookies, [
    'headers' => ['Content-Type: application/x-www-form-urlencoded', 'Content-Length: ' . strlen($payload)],
    'body' => $payload,
]);
echo "HTTP {$r['status']}\n";
foreach ($r['headers'] as $h) if (stripos($h, 'location:') === 0) echo "  -> " . trim($h) . "\n";
if ($r['status'] !== 302) { echo substr($r['body'], 0, 500); exit(1); }

echo "\n===== 2. GET /admin (dashboard) =====\n";
$r = http('GET', "$base/admin", $cookies);
echo "HTTP {$r['status']}\n";
expect($r['body'], ['Bodhira Demo School', 'STUDENTS', 'TEACHERS', 'PARENTS', 'CLASSES', 'Quick Actions', 'Recent Signups']);

echo "\n===== 3. GET /admin/users =====\n";
$r = http('GET', "$base/admin/users", $cookies);
echo "HTTP {$r['status']}\n";
expect($r['body'], ['Anita Sharma', 'Rahul Verma', 'Suresh Verma', 'Active', 'Deactivate']);

echo "\n===== 4. GET /admin/users?role=teacher (filter) =====\n";
$r = http('GET', "$base/admin/users?role=teacher", $cookies);
expect($r['body'], ['Anita Sharma']);

echo "\n===== 5. GET /admin/users/create =====\n";
$r = http('GET', "$base/admin/users/create", $cookies);
echo "HTTP {$r['status']}\n";
expect($r['body'], ['Create User', 'FULL NAME', 'ROLE', 'EMAIL', 'PASSWORD']);

echo "\n===== 6. POST create new student =====\n";
$ts = time();
$csrf = extractCsrf($r['body']);
$payload = http_build_query([
    '_token' => $csrf,
    'name' => "Test Student $ts",
    'email' => "teststudent$ts@bodhira.test",
    'phone' => '',
    'role' => 'student',
    'grade' => '9',
    'gender' => 'male',
    'password' => 'password',
]);
$r = http('POST', "$base/admin/users", $cookies, [
    'headers' => ['Content-Type: application/x-www-form-urlencoded', 'Content-Length: ' . strlen($payload)],
    'body' => $payload,
]);
echo "HTTP {$r['status']}\n";
foreach ($r['headers'] as $h) if (stripos($h, 'location:') === 0) echo "  -> " . trim($h) . "\n";

echo "\n===== 7. GET /admin/classes =====\n";
$r = http('GET', "$base/admin/classes", $cookies);
echo "HTTP {$r['status']}\n";
expect($r['body'], ['Grade 9 - A', 'students', 'subjects']);

echo "\n===== 8. GET /admin/classes/1 (manage) =====\n";
$r = http('GET', "$base/admin/classes/1", $cookies);
echo "HTTP {$r['status']}\n";
// LINK SUBJECT form only shows if there are unlinked subjects; all 5 are linked in seed.
expect($r['body'], ['Grade 9 - A', 'Students (', 'Subjects (', 'Mathematics']);

echo "\n===== 9. GET /admin/subjects =====\n";
$r = http('GET', "$base/admin/subjects", $cookies);
echo "HTTP {$r['status']}\n";
expect($r['body'], ['Mathematics', 'Science', 'English', '+ New Subject']);

echo "\n===== 10. POST create new subject =====\n";
$csrf = extractCsrf($r['body']);
$payload = http_build_query([
    '_token' => $csrf,
    'name' => 'Physics Test '.$ts,
    'icon' => '⚛️',
    'color' => '#8B5CF6',
    'grade' => '9',
    'description' => 'Test subject for smoke test',
]);
$r = http('POST', "$base/admin/subjects", $cookies, [
    'headers' => ['Content-Type: application/x-www-form-urlencoded', 'Content-Length: ' . strlen($payload)],
    'body' => $payload,
]);
echo "HTTP {$r['status']}\n";

$r = http('GET', "$base/admin/subjects", $cookies);
expect($r['body'], ['Physics Test '.$ts]);

echo "\n===== 11. GET /admin/analytics =====\n";
$r = http('GET', "$base/admin/analytics", $cookies);
echo "HTTP {$r['status']}\n";
expect($r['body'], ['School Analytics', 'LESSONS COMPLETED', 'Attendance — Last 7 Days', 'Class Performance', 'Grade 9 - A']);

echo "\n===== 12. SPA-mode API: GET /api/v1/admin/home =====\n";
$xsrf = urldecode($cookies['XSRF-TOKEN'] ?? '');
$r = http('GET', "$base/api/v1/admin/home", $cookies, [
    'headers' => ['Accept: application/json', 'X-Requested-With: XMLHttpRequest', 'X-XSRF-TOKEN: '.$xsrf, 'Referer: '.$base.'/admin'],
]);
echo "HTTP {$r['status']}\n";
$j = json_decode($r['body'], true);
echo "  success: ".var_export($j['success'] ?? null, true)."\n";
echo "  students: ".($j['data']['stats']['students'] ?? 'NA')."\n";
echo "  teachers: ".($j['data']['stats']['teachers'] ?? 'NA')."\n";
echo "  classes: ".($j['data']['stats']['classes'] ?? 'NA')."\n";

echo "\n===== 13. SPA-mode API: GET /api/v1/admin/users?role=student =====\n";
$r = http('GET', "$base/api/v1/admin/users?role=student", $cookies, [
    'headers' => ['Accept: application/json', 'X-Requested-With: XMLHttpRequest', 'X-XSRF-TOKEN: '.$xsrf, 'Referer: '.$base.'/admin'],
]);
echo "HTTP {$r['status']}\n";
$j = json_decode($r['body'], true);
echo "  total: ".($j['meta']['total'] ?? 'NA')."\n";

echo "\n===== 14. Auth boundary: teacher tries /admin (expect 403) =====\n";
$cookies = [];
$r = http('GET', "$base/login", $cookies);
$csrf = extractCsrf($r['body']);
$payload = http_build_query(['_token' => $csrf, 'identifier' => 'teacher@bodhira.test', 'password' => 'password']);
http('POST', "$base/login", $cookies, [
    'headers' => ['Content-Type: application/x-www-form-urlencoded', 'Content-Length: ' . strlen($payload)],
    'body' => $payload,
]);
$r = http('GET', "$base/admin", $cookies);
echo "HTTP {$r['status']} (expected 403)\n";

echo "\n✅ admin smoke test finished\n";
