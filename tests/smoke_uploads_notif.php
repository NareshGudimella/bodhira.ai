<?php
/** Smoke test for Batch A — file uploads + notifications. */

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
        'follow_location' => 0, 'max_redirects' => 0, 'timeout' => 60,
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
    foreach ($needles as $n) echo (str_contains($body, $n) ? "  ✓ " : "  ✗ MISSING: ") . "$n\n";
}
function csrf(string $body): ?string {
    return preg_match('#name="_token" value="([^"]+)"#', $body, $m) ? $m[1] : null;
}
function login(string $base, array &$cookies, string $email): bool {
    $r = http('GET', "$base/login", $cookies);
    $payload = http_build_query(['_token' => csrf($r['body']), 'identifier' => $email, 'password' => 'password']);
    $r = http('POST', "$base/login", $cookies, [
        'headers' => ['Content-Type: application/x-www-form-urlencoded', 'Content-Length: '.strlen($payload)],
        'body' => $payload,
    ]);
    return $r['status'] === 302;
}

/** Build a multipart body with files. */
function multipart(array $fields, array $files = []): array {
    $boundary = '----BodhiraSmoke'.bin2hex(random_bytes(8));
    $body = '';
    foreach ($fields as $k => $v) {
        $body .= "--$boundary\r\n";
        $body .= "Content-Disposition: form-data; name=\"$k\"\r\n\r\n$v\r\n";
    }
    foreach ($files as $k => $f) {
        $body .= "--$boundary\r\n";
        $body .= "Content-Disposition: form-data; name=\"$k\"; filename=\"{$f['name']}\"\r\n";
        $body .= "Content-Type: {$f['mime']}\r\n\r\n";
        $body .= $f['content']."\r\n";
    }
    $body .= "--$boundary--\r\n";
    return [$boundary, $body];
}

// Build a tiny valid PDF (smallest possible)
$pdf = "%PDF-1.4\n1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj\n2 0 obj<</Type/Pages/Count 1/Kids[3 0 R]>>endobj\n3 0 obj<</Type/Page/Parent 2 0 R/MediaBox[0 0 612 792]>>endobj\nxref\n0 4\n0000000000 65535 f\n0000000009 00000 n\n0000000052 00000 n\n0000000099 00000 n\ntrailer<</Size 4/Root 1 0 R>>\nstartxref\n149\n%%EOF\n";

echo "===== 1. Login as TEACHER + create assignment WITH file =====\n";
if (! login($base, $cookies, 'teacher@bodhira.test')) { echo "login failed\n"; exit(1); }

$r = http('GET', "$base/teacher/assignments/create", $cookies);
$token = csrf($r['body']);
$ts = time();
[$boundary, $body] = multipart([
    '_token' => $token,
    'class_id' => 1,
    'subject_id' => 1,
    'title' => "Smoke-A Assignment $ts",
    'description' => 'Uploaded via smoke test',
    'due_date' => date('Y-m-d\TH:i', strtotime('+7 days')),
    'max_marks' => 50,
], [
    'attachment' => ['name' => 'instructions.pdf', 'mime' => 'application/pdf', 'content' => $pdf],
]);
$r = http('POST', "$base/teacher/assignments", $cookies, [
    'headers' => ["Content-Type: multipart/form-data; boundary=$boundary", 'Content-Length: '.strlen($body)],
    'body' => $body,
]);
echo "HTTP {$r['status']}\n";
$loc = null;
foreach ($r['headers'] as $h) if (stripos($h, 'location:') === 0) $loc = trim(substr($h, 9));
echo "  -> $loc\n";
preg_match('#/assignments/(\d+)$#', $loc, $m);
$assignmentId = (int) ($m[1] ?? 0);

echo "\n===== 2. Assignment detail page shows the uploaded attachment =====\n";
$r = http('GET', "$base/teacher/assignments/$assignmentId", $cookies);
expect($r['body'], ["Smoke-A Assignment $ts", 'Rahul Verma', 'Pending']);

echo "\n===== 3. Verify storage file exists =====\n";
echo shell_exec('find d:/xampp/htdocs/_bodhiraai.com/storage/app/public/assignments -name "*.pdf" -newer d:/xampp/htdocs/_bodhiraai.com/composer.json 2>/dev/null | head -3');

echo "\n===== 4. Login as STUDENT — should see 'New assignment' notification =====\n";
$cookies = [];
login($base, $cookies, 'student@bodhira.test');
$r = http('GET', "$base/notifications", $cookies);
echo "HTTP {$r['status']}\n";
expect($r['body'], ['Notifications', 'New assignment', "Smoke-A Assignment $ts"]);

echo "\n===== 5. Student visits the assignment page (attachment link should be present) =====\n";
$r = http('GET', "$base/student/assignments/$assignmentId", $cookies);
echo "HTTP {$r['status']}\n";
expect($r['body'], ["Smoke-A Assignment $ts", "Download teacher's attachment", 'Submit Your Work']);

echo "\n===== 6. Student submits with a file upload =====\n";
$token = csrf($r['body']);
[$boundary, $body] = multipart([
    '_token' => $token,
    'note' => 'My work — smoke test',
], [
    'file' => ['name' => 'my-answers.pdf', 'mime' => 'application/pdf', 'content' => $pdf],
]);
$r = http('POST', "$base/student/assignments/$assignmentId/submit", $cookies, [
    'headers' => ["Content-Type: multipart/form-data; boundary=$boundary", 'Content-Length: '.strlen($body)],
    'body' => $body,
]);
echo "HTTP {$r['status']}\n";

echo "\n===== 7. Login as TEACHER — should see 'New submission' notification =====\n";
$cookies = [];
login($base, $cookies, 'teacher@bodhira.test');
$r = http('GET', "$base/notifications", $cookies);
expect($r['body'], ['New submission', 'Rahul Verma submitted', "Smoke-A Assignment $ts"]);

echo "\n===== 8. Teacher grades — student should get 'Assignment graded' notification =====\n";
$r = http('GET', "$base/teacher/assignments/$assignmentId", $cookies);
preg_match('#href="[^"]*/submissions/(\d+)/grade"#', $r['body'], $m);
$subId = (int) ($m[1] ?? 0);
echo "  submission_id: $subId\n";
$r = http('GET', "$base/teacher/submissions/$subId/grade", $cookies);
$token = csrf($r['body']);
$payload = http_build_query(['_token' => $token, 'score' => 38, 'feedback' => 'Solid attempt!']);
$r = http('POST', "$base/teacher/submissions/$subId/grade", $cookies, [
    'headers' => ['Content-Type: application/x-www-form-urlencoded', 'Content-Length: '.strlen($payload)],
    'body' => $payload,
]);
echo "HTTP {$r['status']}\n";

echo "\n===== 9. Student notification page now shows 'Assignment graded' =====\n";
$cookies = [];
login($base, $cookies, 'student@bodhira.test');
$r = http('GET', "$base/notifications", $cookies);
expect($r['body'], ['Assignment graded', '38/50']);

echo "\n===== 10. SPA-mode API: GET /api/v1/me/notifications =====\n";
$xsrf = urldecode($cookies['XSRF-TOKEN'] ?? '');
$r = http('GET', "$base/api/v1/me/notifications", $cookies, [
    'headers' => ['Accept: application/json', 'X-Requested-With: XMLHttpRequest', 'X-XSRF-TOKEN: '.$xsrf, 'Referer: '.$base.'/notifications'],
]);
echo "HTTP {$r['status']}\n";
$j = json_decode($r['body'], true);
echo "  total: ".($j['meta']['total'] ?? 'NA')."\n";
echo "  unread: ".($j['meta']['unread_count'] ?? 'NA')."\n";
echo "  first.type: ".($j['data'][0]['type'] ?? 'NA')."\n";

echo "\n===== 11. POST /api/v1/me/notifications/read-all =====\n";
$payload = '';
$r = http('POST', "$base/api/v1/me/notifications/read-all", $cookies, [
    'headers' => ['Accept: application/json', 'X-Requested-With: XMLHttpRequest', 'X-XSRF-TOKEN: '.$xsrf, 'Referer: '.$base.'/notifications', 'Content-Length: 0'],
]);
echo "HTTP {$r['status']}\n";
$j = json_decode($r['body'], true);
echo "  marked: ".($j['data']['marked'] ?? 'NA')."\n";

$r = http('GET', "$base/api/v1/me/notifications", $cookies, [
    'headers' => ['Accept: application/json', 'X-Requested-With: XMLHttpRequest', 'X-XSRF-TOKEN: '.$xsrf, 'Referer: '.$base.'/notifications'],
]);
$j = json_decode($r['body'], true);
echo "  unread after: ".($j['meta']['unread_count'] ?? 'NA')."\n";

echo "\n✅ batch A smoke test finished\n";
