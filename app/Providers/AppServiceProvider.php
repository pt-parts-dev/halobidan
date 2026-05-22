<?php

namespace App\Providers;

use App\Auth\StrictUuidUserProvider;
use App\Models\AntenatalVisit;
use App\Models\EducationArticle;
use App\Models\Patient;
use App\Models\Pregnancy;
use App\Models\Schedule;
use App\Policies\AntenatalVisitPolicy;
use App\Policies\EducationArticlePolicy;
use App\Policies\PatientPolicy;
use App\Policies\PregnancyPolicy;
use App\Policies\SchedulePolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Auth::provider('eloquent_uuid_strict', function ($app, array $config) {
            return new StrictUuidUserProvider($app['hash'], $config['model']);
        });

        if (app()->environment('production')) {
            URL::forceScheme('https');
        }

        Gate::policy(Patient::class, PatientPolicy::class);
        Gate::policy(Pregnancy::class, PregnancyPolicy::class);
        Gate::policy(AntenatalVisit::class, AntenatalVisitPolicy::class);
        Gate::policy(Schedule::class, SchedulePolicy::class);
        Gate::policy(EducationArticle::class, EducationArticlePolicy::class);

        RateLimiter::for('login-store', function (Request $request): array {
            $identifier = Str::lower((string) ($request->input('identifier') ?: $request->input('email') ?: 'guest'));
            $role = Str::lower((string) $request->input('role', 'unknown'));
            $ip = (string) $request->ip();

            return [
                Limit::perMinute(8)->by('login:'.$role.':'.$identifier.':'.$ip),
                Limit::perMinute(20)->by('login-ip:'.$ip),
            ];
        });

        RateLimiter::for('login-verify', function (Request $request): array {
            $userId = (string) ($request->input('user_id') ?: 'guest');
            $ip = (string) $request->ip();

            return [
                Limit::perMinute(6)->by('otp:'.$userId.':'.$ip),
                Limit::perMinute(15)->by('otp-ip:'.$ip),
            ];
        });

        RateLimiter::for('register-store', function (Request $request): array {
            $email = Str::lower((string) $request->input('email', 'unknown'));
            $ip = (string) $request->ip();

            return [
                Limit::perMinutes(10, 3)->by('register:'.$email.':'.$ip),
                Limit::perDay(10)->by('register-ip-day:'.$ip),
            ];
        });

        RateLimiter::for('register-ai-city', function (Request $request): array {
            $ip = (string) $request->ip();

            return [
                Limit::perMinute(20)->by('register-ai-city:'.$ip),
            ];
        });

        RateLimiter::for('google-login-callback', function (Request $request): array {
            $ip = (string) $request->ip();

            return [
                Limit::perMinute(12)->by('google-callback:'.$ip),
            ];
        });

        RateLimiter::for('verification-resend', function (Request $request): array {
            $email = Str::lower((string) $request->input('email', 'unknown'));
            $ip = (string) $request->ip();

            return [
                Limit::perMinute(3)->by('verification-resend:'.$email.':'.$ip),
                Limit::perMinute(6)->by('verification-resend-ip:'.$ip),
            ];
        });

        if (filter_var((string) env('DB_LOG_QUERIES', false), FILTER_VALIDATE_BOOL)) {
            $slowMs = (int) env('DB_SLOW_QUERY_MS', 250);

            DB::listen(function ($query) use ($slowMs): void {
                if ((float) $query->time < $slowMs) {
                    return;
                }

                Log::warning('slow-query', [
                    'sql' => $query->sql,
                    'bindings' => $query->bindings,
                    'time_ms' => $query->time,
                    'connection' => $query->connectionName,
                ]);
            });
        }
    }
}
