<?php
/**
 * Smoke test for the Student web flow + SPA-mode API session auth.
 * Run with the dev server already listening on http://127.0.0.1:8000.
 */

$base = 'http://127.0.0.1:8000';
$cookies = [];
$lastError = null;

function http(string $method, string $url, array &$cookies, array $opts = []): array {
    global $lastError;
    $headers = $opts['headers'] ?? [];
    $body = $opts['body'] ?? null;

    if (! empty($cookies)) {
        $pairs = [];
        foreach ($cookies as $k => $v) $pairs[] = "$k=$v";
        $headers[] = 'Cookie: ' . implode('; ', $pairs);
    }

    $ctx = stream_context_create([
        'http' => [
            'method' => $method,
            'header' => implode("\r\n", $headers),
            'content' => $body,
            'ignore_errors' => true,
            'follow_location' => 0,
            'max_redirects' => 0,
            'timeout' => 45,
        ],
    ]);
    $resp = @file_get_contents($url, false, $ctx);
    if ($resp === false) {
        $lastError = error_get_last()['message'] ?? 'unknown';
        return ['status' => 0, 'body' => '', 'headers' => []];
    }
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

function assertContains(string $body, array $needles): void {
    foreach ($needles as $n) {
        $ok = str_contains($body, $n);
        echo ($ok ? "  ✓ " : "  ✗ MISSING: ") . "$n\n";
    }
}

function extractCsrf(string $body): ?string {
    if (preg_match('#name="_token" value="([^"]+)"#', $body, $m)) return $m[1];
    if (preg_match('#name="csrf-token" content="([^"]+)"#', $body, $m)) return $m[1];
    return null;
}

echo "===== 1. GET /login =====\n";
$r = http('GET', "$base/login", $cookies);
echo "HTTP {$r['status']}, len " . strlen($r['body']) . "\n";
if (! preg_match('#name="_token" value="([^"]+)"#', $r['body'], $m)) {
    fwrite(STDERR, "FAILED: could not find CSRF token.\n");
    exit(1);
}
$csrf = $m[1];
echo "CSRF token len: " . strlen($csrf) . "\n";

echo "\n===== 2. POST /login (student) =====\n";
$payload = http_build_query([
    '_token' => $csrf,
    'identifier' => 'student@bodhira.test',
    'password' => 'password',
]);
$r = http('POST', "$base/login", $cookies, [
    'headers' => ['Content-Type: application/x-www-form-urlencoded', 'Content-Length: ' . strlen($payload)],
    'body' => $payload,
]);
echo "HTTP {$r['status']}\n";
foreach ($r['headers'] as $h) if (stripos($h, 'location:') === 0) echo "  -> " . trim($h) . "\n";
if ($r['status'] !== 302) { echo "Login did NOT redirect — auth failed. Body excerpt:\n"; echo substr($r['body'], 0, 600); exit(1); }

echo "\n===== 3. GET /student (dashboard) =====\n";
$r = http('GET', "$base/student", $cookies);
echo "HTTP {$r['status']}\n";
assertContains($r['body'], ['Rahul Verma', 'GOOD', 'STREAK', 'SUBJECTS', 'XP POINTS', 'Your Subjects']);

echo "\n===== 4. GET /student/subjects =====\n";
$r = http('GET', "$base/student/subjects", $cookies);
echo "HTTP {$r['status']}\n";
assertContains($r['body'], ['Mathematics', 'Science', 'English', 'Social Studies', 'Computer Science']);

echo "\n===== 5. GET /student/subjects/1 (chapters) =====\n";
$r = http('GET', "$base/student/subjects/1", $cookies);
echo "HTTP {$r['status']}\n";
assertContains($r['body'], ['Chapter 1', 'Chapter 2', 'Chapter 3', 'lesson']);

echo "\n===== 6. GET /student/chapters/1 (lessons) =====\n";
$r = http('GET', "$base/student/chapters/1", $cookies);
echo "HTTP {$r['status']}\n";
assertContains($r['body'], ['Lesson 1', 'Lesson 1.1', 'Video', 'Pdf']);

echo "\n===== 7. GET /student/lessons/1 (player) =====\n";
$r = http('GET', "$base/student/lessons/1", $cookies);
echo "HTTP {$r['status']}\n";
assertContains($r['body'], ['<video', 'Mark Complete', 'progress-bar', 'mov_bbb.mp4']);

echo "\n===== 8. GET /student/quizzes =====\n";
$r = http('GET', "$base/student/quizzes", $cookies);
echo "HTTP {$r['status']}\n";
assertContains($r['body'], ['Quiz - Chapter 1', 'questions', 'min', 'Mathematics']);

echo "\n===== 9. GET /student/profile =====\n";
$r = http('GET', "$base/student/profile", $cookies);
echo "HTTP {$r['status']}\n";
assertContains($r['body'], ['Rahul Verma', 'STREAK', 'XP POINTS', 'LESSONS DONE', 'AVG SCORE', 'Achievements']);

echo "\n===== 10. SPA-mode API via session (/api/v1/student/home) =====\n";
$xsrf = urldecode($cookies['XSRF-TOKEN'] ?? '');
$r = http('GET', "$base/api/v1/student/home", $cookies, [
    'headers' => [
        'Accept: application/json',
        'X-Requested-With: XMLHttpRequest',
        'X-XSRF-TOKEN: ' . $xsrf,
        'Referer: ' . $base . '/student',
    ],
]);
echo "HTTP {$r['status']}\n";
$j = json_decode($r['body'], true);
echo "  success: " . var_export($j['success'] ?? null, true) . "\n";
echo "  streak: " . ($j['data']['stats']['streak_days'] ?? 'NA') . "\n";
echo "  subjects: " . count($j['data']['subjects'] ?? []) . "\n";
echo "  upcoming_quizzes: " . count($j['data']['upcoming_quizzes'] ?? []) . "\n";

echo "\n===== 11. Submit a quiz attempt (POST /student/quizzes/1/submit) =====\n";
$rq = http('GET', "$base/student/quizzes/1", $cookies);
$quizCsrf = extractCsrf($rq['body']);
preg_match_all('#name="answers\[(\d+)\]\[\]" value="([A-D])"#', $rq['body'], $opts, PREG_SET_ORDER);
$answers = [];
foreach ($opts as $opt) {
    $qid = $opt[1]; $val = $opt[2];
    if (! isset($answers[$qid])) $answers[$qid] = $val;
}
$body = http_build_query(array_merge(
    ['_token' => $quizCsrf],
    ['answers' => array_map(fn ($v) => [$v], $answers)]
));
$r = http('POST', "$base/student/quizzes/1/submit", $cookies, [
    'headers' => ['Content-Type: application/x-www-form-urlencoded', 'Content-Length: ' . strlen($body)],
    'body' => $body,
]);
echo "HTTP {$r['status']}\n";
foreach ($r['headers'] as $h) if (stripos($h, 'location:') === 0) echo "  -> " . trim($h) . "\n";

if ($r['status'] === 302 && preg_match('#/student/attempts/(\d+)/result#', implode("\n", $r['headers']), $m)) {
    echo "\n===== 12. GET /student/attempts/{$m[1]}/result =====\n";
    $r2 = http('GET', "$base/student/attempts/{$m[1]}/result", $cookies);
    echo "HTTP {$r2['status']}\n";
    assertContains($r2['body'], ['YOUR SCORE', 'QUESTION 1', 'CORRECT', 'Question Breakdown']);
}

echo "\n===== 13. Logout =====\n";
$rp = http('GET', "$base/student/profile", $cookies);
$logoutCsrf = extractCsrf($rp['body']);
$body = http_build_query(['_token' => $logoutCsrf]);
$r = http('POST', "$base/logout", $cookies, [
    'headers' => ['Content-Type: application/x-www-form-urlencoded', 'Content-Length: ' . strlen($body)],
    'body' => $body,
]);
echo "HTTP {$r['status']}\n";
foreach ($r['headers'] as $h) if (stripos($h, 'location:') === 0) echo "  -> " . trim($h) . "\n";

echo "\n✅ smoke test finished\n";
