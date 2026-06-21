<?php
/** Smoke test for Content Management + AI flow. */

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
function csrf(string $body): ?string {
    if (preg_match('#name="_token" value="([^"]+)"#', $body, $m)) return $m[1];
    return null;
}
function login(string $base, array &$cookies, string $identifier): bool {
    $r = http('GET', "$base/login", $cookies);
    $token = csrf($r['body']);
    $payload = http_build_query(['_token' => $token, 'identifier' => $identifier, 'password' => 'password']);
    $r = http('POST', "$base/login", $cookies, [
        'headers' => ['Content-Type: application/x-www-form-urlencoded', 'Content-Length: ' . strlen($payload)],
        'body' => $payload,
    ]);
    return $r['status'] === 302;
}

echo "===== 1. Login as TEACHER + GET /content =====\n";
if (! login($base, $cookies, 'teacher@bodhira.test')) { echo "login failed\n"; exit(1); }
$r = http('GET', "$base/content", $cookies);
echo "HTTP {$r['status']}\n";
expect($r['body'], ['Content Library', 'SUBJECTS', 'CHAPTERS', 'LESSONS', 'Mathematics']);

echo "\n===== 2. GET /content/subjects/1 (manage chapters) =====\n";
$r = http('GET', "$base/content/subjects/1", $cookies);
echo "HTTP {$r['status']}\n";
expect($r['body'], ['Mathematics', 'Chapter 1', 'New Chapter', 'TITLE']);

echo "\n===== 3. POST create new chapter =====\n";
$token = csrf($r['body']);
$ts = time();
$payload = http_build_query([
    '_token' => $token,
    'title' => "Test Chapter $ts",
    'description' => 'Smoke-test chapter',
    'sort_order' => 99,
    'is_published' => '1',
]);
$r = http('POST', "$base/content/subjects/1/chapters", $cookies, [
    'headers' => ['Content-Type: application/x-www-form-urlencoded', 'Content-Length: ' . strlen($payload)],
    'body' => $payload,
]);
echo "HTTP {$r['status']}\n";
$r = http('GET', "$base/content/subjects/1", $cookies);
expect($r['body'], ["Test Chapter $ts"]);

echo "\n===== 4. GET /content/quizzes (builder) =====\n";
$r = http('GET', "$base/content/quizzes", $cookies);
echo "HTTP {$r['status']}\n";
expect($r['body'], ['Quiz Builder', 'New Quiz', 'TITLE', 'DURATION']);

echo "\n===== 5. POST create new quiz =====\n";
$token = csrf($r['body']);
$payload = http_build_query([
    '_token' => $token,
    'title' => "Smoke Quiz $ts",
    'subject_id' => '1',
    'duration_min' => 20,
    'pass_marks' => 6,
]);
$r = http('POST', "$base/content/quizzes", $cookies, [
    'headers' => ['Content-Type: application/x-www-form-urlencoded', 'Content-Length: ' . strlen($payload)],
    'body' => $payload,
]);
echo "HTTP {$r['status']}\n";
$loc = null;
foreach ($r['headers'] as $h) if (stripos($h, 'location:') === 0) $loc = trim(substr($h, 9));
echo "  -> $loc\n";

echo "\n===== 6. POST add a question to the new quiz =====\n";
$r = http('GET', $loc, $cookies);
$token = csrf($r['body']);
$payload = http_build_query([
    '_token' => $token,
    'body' => 'Smoke test: What is 2 + 2?',
    'type' => 'mcq',
    'marks' => 2,
    'options[0]' => '1',
    'options[1]' => '2',
    'options[2]' => '3',
    'options[3]' => '4',
    'correct_answer' => 'D',
    'explanation' => '2 + 2 = 4',
]);
preg_match('#/quizzes/(\d+)/edit$#', $loc, $m);
$quizId = (int) ($m[1] ?? 0);
$r = http('POST', "$base/content/quizzes/$quizId/questions", $cookies, [
    'headers' => ['Content-Type: application/x-www-form-urlencoded', 'Content-Length: ' . strlen($payload)],
    'body' => $payload,
]);
echo "HTTP {$r['status']}\n";

$r = http('GET', "$base/content/quizzes/$quizId/edit", $cookies);
expect($r['body'], ['Smoke test: What is 2 + 2?', '2 + 2 = 4']);

echo "\n===== 7. Login as STUDENT + GET /student =====\n";
$cookies = [];
if (! login($base, $cookies, 'student@bodhira.test')) { echo "login failed\n"; exit(1); }
$r = http('GET', "$base/student", $cookies);
echo "HTTP {$r['status']}\n";
// FOCUS AREA only surfaces when avg quiz < 60%. Rahul is at exactly 60%, so just
// verify the recommendations section + the next-lesson card.
expect($r['body'], ['Rahul Verma', 'AI Recommendations', 'PICK UP WHERE YOU LEFT OFF']);

echo "\n===== 8. GET /student/ai (chat list) =====\n";
$r = http('GET', "$base/student/ai", $cookies);
echo "HTTP {$r['status']}\n";
expect($r['body'], ['AI Doubt Solver', 'Start a conversation', 'New Chat']);

echo "\n===== 9. POST start AI session with initial question =====\n";
$token = csrf($r['body']);
$payload = http_build_query(['_token' => $token, 'body' => 'What is photosynthesis?']);
$r = http('POST', "$base/student/ai", $cookies, [
    'headers' => ['Content-Type: application/x-www-form-urlencoded', 'Content-Length: ' . strlen($payload)],
    'body' => $payload,
]);
echo "HTTP {$r['status']}\n";
$loc = null;
foreach ($r['headers'] as $h) if (stripos($h, 'location:') === 0) $loc = trim(substr($h, 9));
echo "  -> $loc\n";
preg_match('#/ai/(\d+)$#', $loc, $m);
$sessionId = (int) ($m[1] ?? 0);

$r = http('GET', $loc, $cookies);
expect($r['body'], ['Photosynthesis', 'chloroplasts', 'BODHIRA AI']);

echo "\n===== 10. POST reply in same session =====\n";
$token = csrf($r['body']);
$payload = http_build_query(['_token' => $token, 'body' => 'Solve 24 * 17']);
$r = http('POST', "$base/student/ai/$sessionId/messages", $cookies, [
    'headers' => ['Content-Type: application/x-www-form-urlencoded', 'Content-Length: ' . strlen($payload)],
    'body' => $payload,
]);
echo "HTTP {$r['status']}\n";

$r = http('GET', "$base/student/ai/$sessionId", $cookies);
expect($r['body'], ['Quick math', '408']); // 24 * 17 = 408

echo "\n===== 11. SPA-mode API: GET /api/v1/student/ai/sessions =====\n";
$xsrf = urldecode($cookies['XSRF-TOKEN'] ?? '');
$r = http('GET', "$base/api/v1/student/ai/sessions", $cookies, [
    'headers' => ['Accept: application/json', 'X-Requested-With: XMLHttpRequest', 'X-XSRF-TOKEN: '.$xsrf, 'Referer: '.$base.'/student/ai'],
]);
echo "HTTP {$r['status']}\n";
$j = json_decode($r['body'], true);
echo "  sessions returned: ".count($j['data'] ?? [])."\n";

echo "\n===== 12. SPA-mode API: POST /api/v1/student/ai/sessions (start with body) =====\n";
$payload = json_encode(['body' => "Newton's third law in one sentence"]);
$r = http('POST', "$base/api/v1/student/ai/sessions", $cookies, [
    'headers' => [
        'Accept: application/json', 'X-Requested-With: XMLHttpRequest',
        'X-XSRF-TOKEN: '.$xsrf, 'Referer: '.$base.'/student/ai',
        'Content-Type: application/json', 'Content-Length: ' . strlen($payload),
    ],
    'body' => $payload,
]);
echo "HTTP {$r['status']}\n";
$j = json_decode($r['body'], true);
echo "  session_id: " . ($j['data']['session']['id'] ?? 'NA') . "\n";
echo "  messages: " . count($j['data']['messages'] ?? []) . "\n";
echo "  assistant reply contains 'reaction': " . (str_contains(($j['data']['messages'][1]['content'] ?? ''), 'reaction') ? 'YES' : 'NO') . "\n";

echo "\n===== 13. SPA-mode API: GET /api/v1/student/ai/recommendations =====\n";
$r = http('GET', "$base/api/v1/student/ai/recommendations", $cookies, [
    'headers' => ['Accept: application/json', 'X-Requested-With: XMLHttpRequest', 'X-XSRF-TOKEN: '.$xsrf, 'Referer: '.$base.'/student'],
]);
echo "HTTP {$r['status']}\n";
$j = json_decode($r['body'], true);
echo "  weak_areas: " . count($j['data']['weak_areas'] ?? []) . "\n";
echo "  next_lesson: " . ($j['data']['next_lesson']['title'] ?? 'none') . "\n";

echo "\n===== 14. Auth boundary: student tries /content (expect 403) =====\n";
$r = http('GET', "$base/content", $cookies);
echo "HTTP {$r['status']} (expected 403)\n";

echo "\n===== 15. Auth boundary: teacher tries /student/ai (expect 403) =====\n";
$cookies = [];
login($base, $cookies, 'teacher@bodhira.test');
$r = http('GET', "$base/student/ai", $cookies);
echo "HTTP {$r['status']} (expected 403)\n";

echo "\n✅ content + ai smoke test finished\n";
