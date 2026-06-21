<?php

use App\Enums\Role;
use App\Http\Middleware\EnsureActiveSubscription;
use App\Http\Middleware\EnsureRole;
use App\Http\Middleware\ForceHttps;
use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\SetLocale;
use App\Support\ApiResponse;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->statefulApi();
        $middleware->preventRequestForgery(except: ['webhooks/*']);
        $middleware->web(append: [ForceHttps::class, SecurityHeaders::class, SetLocale::class]);
        $middleware->api(append: [SecurityHeaders::class]);
        $middleware->alias([
            'role' => EnsureRole::class,
            'subscribed' => EnsureActiveSubscription::class,
        ]);

        // Already-authenticated users hitting `guest`-only routes (login, register)
        // land on their role-specific dashboard instead of the default /home.
        $middleware->redirectUsersTo(function (Request $request) {
            return match ($request->user()?->role) {
                Role::Student    => route('student.home'),
                Role::Teacher    => route('teacher.home'),
                Role::Parent     => route('parent.home'),
                Role::Admin      => route('admin.home'),
                Role::SuperAdmin => route('super.home'),
                Role::WebAdmin   => route('cms.dashboard'),
                Role::ContentManager => route('cms.images.index'),
                default          => url('/'),
            };
        });

        // Guests hitting the CMS use the dedicated admin login, not the public one.
        $middleware->redirectGuestsTo(function (Request $request) {
            return ($request->is('cms') || $request->is('cms/*') || $request->is('web-admin*'))
                ? route('cms.login')
                : route('login');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (PostTooLargeException $e, Request $request) {
            $limit = ini_get('post_max_size') ?: 'unknown';
            $msg = "Upload too large — your files plus form data exceed PHP's post_max_size ({$limit}). "
                 . "Trim the upload, or raise post_max_size and upload_max_filesize in php.ini.";
            if ($request->is('api/*') || $request->expectsJson()) {
                return ApiResponse::error($msg, 413);
            }
            return back()->withInput($request->except(['content_file', 'thumbnail_file', 'thumbnail_data', '_token']))
                ->withErrors(['upload' => $msg]);
        });
        $exceptions->render(function (ValidationException $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return ApiResponse::error('The given data was invalid.', 422, $e->errors());
            }
        });
        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return ApiResponse::error('Unauthenticated.', 401);
            }
        });
        $exceptions->render(function (Throwable $e, Request $request) {
            if (! ($request->is('api/*') || $request->expectsJson())) {
                return null;
            }
            if ($e instanceof HttpExceptionInterface) {
                return ApiResponse::error($e->getMessage() ?: 'HTTP error', $e->getStatusCode());
            }
            $message = config('app.debug') ? $e->getMessage() : 'Server error';
            return ApiResponse::error($message, 500);
        });
    })->create();

// Webroot is "public_html/" (not the Laravel default "public/").
$app->usePublicPath(dirname(__DIR__).'/public_html');

return $app;
