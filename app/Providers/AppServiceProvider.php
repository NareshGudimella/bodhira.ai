<?php

namespace App\Providers;

use App\Enums\Role;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Ensure the CMS global helpers (cms_setting, cms_settings_group) are
        // available even before `composer dump-autoload` picks up the autoload
        // "files" entry. Guarded by function_exists() inside the file.
        require_once base_path('app/Support/cms_helpers.php');
    }

    public function boot(): void
    {
        // Force HTTPS scheme in URL generator when behind a TLS-terminating proxy.
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        // Who may use the Site Image manager: platform super admins and the
        // dedicated Content Manager role (whose only access is image editing).
        Gate::define('manage-site-images', fn ($user) => in_array(
            $user->role, [Role::SuperAdmin, Role::WebAdmin, Role::ContentManager], true
        ));

        // Eager-load `school` for the authenticated user so every page that
        // reads `auth()->user()->school` (per-school theme, logo, name) avoids
        // an N+1 query on each render.
        view()->composer('partials.school-theme', function () {
            if ($u = auth()->user()) {
                $u->loadMissing('school');
            }
        });

        // Semi-dynamic marketing site: feed the public layout its dynamic chrome
        // (menus, social links, recent posts) and the current page's SEO record
        // from the CMS. All guarded so the site serves even pre-migration.
        view()->composer('layouts.app', function ($view) {
            $empty = ['cmsHeaderMenu' => collect(), 'cmsFooterMenu' => collect(), 'cmsSocial' => collect(), 'cmsRecentPosts' => collect(), 'cmsSeo' => null];
            try {
                $slug = trim(request()->path(), '/') ?: 'home';
                $view->with([
                    'cmsHeaderMenu' => \App\Models\Cms\NavigationMenu::where('key', 'header')->first()?->rootItems()->where('is_active', true)->get() ?? collect(),
                    'cmsFooterMenu' => \App\Models\Cms\NavigationMenu::where('key', 'footer_primary')->first()?->items()->where('is_active', true)->get() ?? collect(),
                    'cmsSocial' => \App\Models\Cms\SocialLink::where('is_active', true)->orderBy('sort_order')->get(),
                    'cmsRecentPosts' => \App\Models\Cms\BlogPost::live()->latest('published_at')->limit(2)->get(),
                    'cmsSeo' => \App\Models\Cms\Page::where('slug', $slug)->first(),
                ]);
            } catch (\Throwable $e) {
                $view->with($empty);
            }
        });

        // Rate limits
        RateLimiter::for('global', fn (Request $r) =>
            Limit::perMinute(120)->by($r->user()?->id ?: $r->ip())
        );

        RateLimiter::for('auth', fn (Request $r) =>
            Limit::perMinute(8)->by($r->ip())
        );

        RateLimiter::for('otp', fn (Request $r) =>
            Limit::perMinute(3)->by($r->input('phone', $r->ip()))
        );

        RateLimiter::for('ai', fn (Request $r) =>
            Limit::perMinute(20)->by($r->user()?->id ?: $r->ip())
        );

        RateLimiter::for('webhooks', fn (Request $r) =>
            Limit::perMinute(60)->by($r->ip())
        );
    }
}
