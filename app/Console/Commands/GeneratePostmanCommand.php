<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

class GeneratePostmanCommand extends Command
{
    protected $signature = 'bodhira:postman {--out=storage/app/bodhira-api.postman_collection.json}';
    protected $description = 'Export all /api/v1/* routes as a Postman v2.1 collection.';

    public function handle(): int
    {
        $routes = collect(Route::getRoutes())
            ->filter(fn ($r) => Str::startsWith($r->uri(), 'api/v1'));

        $folders = [
            'Auth' => [], 'Me' => [],
            'Student' => [], 'Teacher' => [], 'Parent' => [],
            'Admin' => [], 'Super Admin' => [], 'AI' => [], 'Misc' => [],
        ];

        foreach ($routes as $route) {
            $methods = collect($route->methods())->reject(fn ($m) => $m === 'HEAD')->values();
            foreach ($methods as $method) {
                $folder = $this->bucket($route->uri());
                $folders[$folder][] = $this->buildItem($method, $route->uri(), $route->getName(), $route->getActionName());
            }
        }

        $collection = [
            'info' => [
                'name' => 'Bodhira LMS API',
                '_postman_id' => Str::uuid()->toString(),
                'description' => "Full collection of /api/v1/* endpoints.\n\nAuth: Sanctum bearer token. After POST /auth/login, store `data.token` into the {{token}} variable.",
                'schema' => 'https://schema.getpostman.com/json/collection/v2.1.0/collection.json',
            ],
            'item' => [],
            'variable' => [
                ['key' => 'base_url', 'value' => 'http://127.0.0.1:8000', 'type' => 'string'],
                ['key' => 'token', 'value' => '', 'type' => 'string'],
            ],
            'auth' => [
                'type' => 'bearer',
                'bearer' => [['key' => 'token', 'value' => '{{token}}', 'type' => 'string']],
            ],
        ];

        foreach ($folders as $name => $items) {
            if (empty($items)) continue;
            $collection['item'][] = [
                'name' => $name,
                'item' => $items,
            ];
        }

        $path = base_path((string) $this->option('out'));
        @mkdir(dirname($path), 0775, true);
        file_put_contents($path, json_encode($collection, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        $count = $routes->count();
        $this->info("Wrote $count endpoints to $path");
        return self::SUCCESS;
    }

    protected function bucket(string $uri): string
    {
        if (Str::contains($uri, '/auth')) return 'Auth';
        if (Str::contains($uri, '/me/')) return 'Me';
        if (Str::contains($uri, '/student/ai')) return 'AI';
        if (Str::contains($uri, '/student/')) return 'Student';
        if (Str::contains($uri, '/teacher/')) return 'Teacher';
        if (Str::contains($uri, '/parent/')) return 'Parent';
        if (Str::contains($uri, '/admin/')) return 'Admin';
        if (Str::contains($uri, '/super/')) return 'Super Admin';
        return 'Misc';
    }

    protected function buildItem(string $method, string $uri, ?string $name, string $action): array
    {
        $needsAuth = ! Str::contains($uri, '/auth/login')
            && ! Str::contains($uri, '/auth/register')
            && ! Str::contains($uri, '/auth/otp/')
            && ! Str::endsWith($uri, '/ping');

        $rawUrl = '{{base_url}}/'.$uri;
        $segments = explode('/', $uri);
        $hasBody = in_array($method, ['POST', 'PATCH', 'PUT'], true);

        $item = [
            'name' => trim($method.' /'.$uri),
            'request' => [
                'method' => $method,
                'header' => [
                    ['key' => 'Accept', 'value' => 'application/json'],
                ],
                'url' => [
                    'raw' => $rawUrl,
                    'host' => ['{{base_url}}'],
                    'path' => array_filter($segments),
                ],
            ],
        ];

        if ($needsAuth) {
            $item['request']['auth'] = [
                'type' => 'bearer',
                'bearer' => [['key' => 'token', 'value' => '{{token}}', 'type' => 'string']],
            ];
        }

        if ($hasBody) {
            $body = $this->bodyFor($uri, $method);
            if ($body !== null) {
                $item['request']['header'][] = ['key' => 'Content-Type', 'value' => 'application/json'];
                $item['request']['body'] = [
                    'mode' => 'raw',
                    'raw' => json_encode($body, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES),
                    'options' => ['raw' => ['language' => 'json']],
                ];
            }
        }

        // Route param hints
        $params = [];
        foreach ($segments as $s) {
            if (preg_match('/^\{(\w+)/', $s, $m)) {
                $params[] = $m[1];
            }
        }
        $desc = "Handler: $action";
        if ($name) $desc .= "\nName: $name";
        if (! empty($params)) $desc .= "\nReplace path params: ".implode(', ', $params);
        $item['request']['description'] = $desc;

        return $item;
    }

    protected function bodyFor(string $uri, string $method): ?array
    {
        $bodies = [
            'api/v1/auth/login'         => ['identifier' => 'student@bodhira.test', 'password' => 'password', 'device' => 'mobile'],
            'api/v1/auth/register'      => ['name' => 'Demo', 'email' => 'demo@example.com', 'password' => 'password', 'password_confirmation' => 'password', 'role' => 'student', 'grade' => '9'],
            'api/v1/auth/otp/send'      => ['phone' => '+919999900099'],
            'api/v1/auth/otp/verify'    => ['phone' => '+919999900099', 'otp' => '123456'],
            'api/v1/student/lessons/{lesson}/progress' => ['watched_seconds' => 120, 'completed' => false],
            'api/v1/student/attempts/{attempt}/answer' => ['question_id' => 1, 'answer' => ['B']],
            'api/v1/student/ai/sessions' => ['title' => 'Chapter doubt', 'body' => 'Explain photosynthesis'],
            'api/v1/student/ai/sessions/{session}/messages' => ['body' => 'Solve 24 * 17'],
            'api/v1/teacher/assignments' => ['class_id' => 1, 'subject_id' => 1, 'title' => 'Worksheet', 'description' => '…', 'due_date' => '2026-12-31T23:59:00', 'max_marks' => 100],
            'api/v1/teacher/classes/{class}/attendance' => ['date' => date('Y-m-d'), 'records' => ['1' => 'present']],
            'api/v1/teacher/submissions/{submission}/grade' => ['score' => 42, 'feedback' => 'Well done.'],
            'api/v1/admin/users' => ['name' => 'New User', 'email' => 'new@ex.com', 'role' => 'student', 'grade' => '9', 'password' => 'password'],
            'api/v1/admin/classes' => ['grade' => '9', 'section' => 'B', 'academic_year' => '2026-27'],
            'api/v1/admin/classes/{class}/students' => ['student_id' => 1, 'roll_no' => '09B01'],
            'api/v1/admin/classes/{class}/subjects' => ['subject_id' => 1, 'teacher_id' => 3],
            'api/v1/admin/subjects' => ['name' => 'Physics', 'grade' => '9', 'icon' => '⚛️', 'color' => '#8B5CF6'],
            'api/v1/super/schools' => ['name' => 'New School', 'code' => 'NEW123', 'plan' => 'starter', 'email' => 'info@new.school'],
        ];
        return $bodies[$uri] ?? null;
    }
}
