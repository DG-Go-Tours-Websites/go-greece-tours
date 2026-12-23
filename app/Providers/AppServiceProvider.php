<?php

namespace App\Providers;

use App\Models\Setting;
use App\Services\History\VersionContext;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Event;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(\App\Services\History\VersionContext::class);
    }

    public function boot(): void
    {
        // Enquiry forms: per-IP limits (minute and hour). Tune in config/gogreece.php.
        RateLimiter::for('enquiries', fn (Request $request) => [
            Limit::perMinute((int) config('gogreece.rate_limit_per_minute'))->by($request->ip()),
            Limit::perHour((int) config('gogreece.rate_limit_per_hour'))->by($request->ip()),
        ]);

        // Admin login: 5 attempts per minute per email+IP.
        RateLimiter::for('admin-login', fn (Request $request) => Limit::perMinute(5)->by(strtolower((string) $request->input('email')).'|'.$request->ip()));

        // Admin History: remember how versioned items were before an admin request changes them (see RecordVersions middleware).
        Event::listen(['eloquent.saving: *', 'eloquent.deleting: *', 'eloquent.restoring: *'], function (string $event, array $payload) {
            $context = app(VersionContext::class);
            if ($context->active && ($payload[0] ?? null) instanceof Model) {
                $context->seen($payload[0], true);
            }
        });
        Event::listen(['eloquent.created: *', 'eloquent.updated: *', 'eloquent.deleted: *', 'eloquent.restored: *', 'eloquent.forceDeleted: *'], function (string $event, array $payload) {
            $context = app(VersionContext::class);
            if ($context->active && ($payload[0] ?? null) instanceof Model) {
                $context->seen($payload[0], false);
            }
        });

        // $site = all site settings (brand, contact details, tracking IDs...) in every view.
        View::composer('*', function ($view) {
            $view->with('site', Setting::all_());
        });
    }
}
