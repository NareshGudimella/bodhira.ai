<?php
/** Smoke test for the Teacher web flow + SPA-mode API session auth. */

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
    if (preg_match('#name="csrf-token" content="([^"]+)"#', $body, $m)) return $m[1];
    return null;
}

echo "===== 1. Login as TEACHER =====\n";
$r = http('GET', "$base/login", $cookies);
$csrf = extractCsrf($r['body']);
$payload = http_build_query(['_token' => $csrf, 'identifier' => 'teacher@bodhira.test', 'password' => 'password']);
$r = http('POST', "$base/login", $cookies, [
    'headers' => ['Content-Type: application/x-www-form-urlencoded', 'Content-Length: ' . strlen($payload)],
    'body' => $payload,
]);
echo "HTTP {$r['status']}\n";
foreach ($r['headers'] as $h) if (stripos($h, 'location:') === 0) echo "  -> " . trim($h) . "\n";
if ($r['status'] !== 302) { echo substr($r['body'], 0, 500); exit(1); }

echo "\n===== 2. GET /teacher (dashboard) =====\n";
$r = http('GET', "$base/teacher", $cookies);
echo "HTTP {$r['status']}\n";
expect($r['body'], ['Anita Sharma', 'PENDING GRADING', 'ACTIVE ASSIGNMENTS', 'Recent Submissions', 'Bodhira Demo School']);

echo "\n===== 3. GET /teacher/classes =====\n";
$r = http('GET', "$base/teacher/classes", $cookies);
echo "HTTP {$r['status']}\n";
expect($r['body'], ['Grade 9 - A', 'STUDENTS']);

echo "\n===== 4. GET /teacher/classes/1 (overview) =====\n";
$r = http('GET', "$base/teacher/classes/1", $cookies);
echo "HTTP {$r['status']}\n";
expect($r['body'], ['Rahul Verma', 'STUDENTS', 'SUBJECTS', 'ATTENDANCE', 'Recent Quiz Scores']);

echo "\n===== 5. GET /teacher/classes/1/attendance =====\n";
$r = http('GET', "$base/teacher/classes/1/attendance", $cookies);
echo "HTTP {$r['status']}\n";
expect($r['body'], ['Rahul Verma', 'Present', 'Absent', 'Late', 'Excused', 'Mark all Present']);
$attCsrf = extractCsrf($r['body']);

echo "\n===== 6. POST /teacher/classes/1/attendance =====\n";
$today = date('Y-m-d');
$payload = http_build_query([
    '_token' => $attCsrf,
    'date' => $today,
    'records' => [4 => 'present'],  // student id 4 = Rahul
]);
$r = http('POST', "$base/teacher/classes/1/attendance", $cookies, [
    'headers' => ['Content-Type: application/x-www-form-urlencoded', 'Content-Length: ' . strlen($payload)],
    'body' => $payload,
]);
echo "HTTP {$r['status']}\n";

echo "\n===== 7. GET /teacher/assignments =====\n";
$r = http('GET', "$base/teacher/assignments", $cookies);
echo "HTTP {$r['status']}\n";
expect($r['body'], ['Chapter 1 Practice Sheet', 'Polynomials Worksheet', 'submissions']);

echo "\n===== 8. GET /teacher/assignments/1 (detail) =====\n";
// Reset the submission to a fresh 'submitted' state so this test is idempotent.
shell_exec('php artisan tinker --execute="\App\Models\AssignmentSubmission::find(1)?->forceFill([\"status\"=>\"submitted\",\"score\"=>null,\"feedback\"=>null,\"graded_by\"=>null,\"graded_at\"=>null])->save();"');
$r = http('GET', "$base/teacher/assignments/1", $cookies);
echo "HTTP {$r['status']}\n";
expect($r['body'], ['Chapter 1 Practice Sheet', 'Rahul Verma', 'Submitted', 'Grade →']);

echo "\n===== 9. GET /teacher/submissions/1/grade =====\n";
$r = http('GET', "$base/teacher/submissions/1/grade", $cookies);
echo "HTTP {$r['status']}\n";
$gradeCsrf = extractCsrf($r['body']);
expect($r['body'], ['Grade Submission', 'STUDENT', 'SCORE', 'FEEDBACK']);

echo "\n===== 10. POST /teacher/submissions/1/grade =====\n";
$payload = http_build_query(['_token' => $gradeCsrf, 'score' => 42, 'feedback' => 'Great work on problems 1-10.']);
$r = http('POST', "$base/teacher/submissions/1/grade", $cookies, [
    'headers' => ['Content-Type: application/x-www-form-urlencoded', 'Content-Length: ' . strlen($payload)],
    'body' => $payload,
]);
echo "HTTP {$r['status']}\n";
foreach ($r['headers'] as $h) if (stripos($h, 'location:') === 0) echo "  -> " . trim($h) . "\n";

echo "\n===== 11. GET /teacher/assignments/1 (after grading) =====\n";
$r = http('GET', "$base/teacher/assignments/1", $cookies);
expect($r['body'], ['Graded', '42/50', 'Review']);

echo "\n===== 12. GET /teacher/quizzes =====\n";
$r = http('GET', "$base/teacher/quizzes", $cookies);
echo "HTTP {$r['status']}\n";
expect($r['body'], ['Quiz - Chapter', 'attempts', 'min']);

echo "\n===== 13. GET /teacher/quizzes/1/analytics =====\n";
$r = http('GET', "$base/teacher/quizzes/1/analytics", $cookies);
echo "HTTP {$r['status']}\n";
expect($r['body'], ['ATTEMPTS', 'AVG SCORE', 'PASS RATE', 'HIGHEST', 'Rahul Verma']);

echo "\n===== 14. SPA-mode API: GET /api/v1/teacher/home =====\n";
$xsrf = urldecode($cookies['XSRF-TOKEN'] ?? '');
$r = http('GET', "$base/api/v1/teacher/home", $cookies, [
    'headers' => [
        'Accept: application/json',
        'X-Requested-With: XMLHttpRequest',
        'X-XSRF-TOKEN: ' . $xsrf,
        'Referer: ' . $base . '/teacher',
    ],
]);
echo "HTTP {$r['status']}\n";
$j = json_decode($r['body'], true);
echo "  success: " . var_export($j['success'] ?? null, true) . "\n";
echo "  classes_count: " . ($j['data']['stats']['classes_count'] ?? 'NA') . "\n";
echo "  students_count: " . ($j['data']['stats']['students_count'] ?? 'NA') . "\n";
echo "  pending_grading: " . ($j['data']['stats']['pending_grading'] ?? 'NA') . "\n";

echo "\n===== 15. Auth boundary: student tries /teacher (expect 403) =====\n";
$cookies = [];
$r = http('GET', "$base/login", $cookies);
$csrf = extractCsrf($r['body']);
$payload = http_build_query(['_token' => $csrf, 'identifier' => 'student@bodhira.test', 'password' => 'password']);
http('POST', "$base/login", $cookies, [
    'headers' => ['Content-Type: application/x-www-form-urlencoded', 'Content-Length: ' . strlen($payload)],
    'body' => $payload,
]);
$r = http('GET', "$base/teacher", $cookies);
echo "HTTP {$r['status']} (expected 403)\n";

echo "\n✅ teacher smoke test finished\n";
