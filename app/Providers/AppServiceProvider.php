<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Relations\Relation;
use App\Models\Party;
use App\Models\Candidate;
use App\Models\ListEntity;
use App\Models\User;
use Illuminate\Support\Facades\Schema;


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
        Schema::defaultStringLength(191);

        // Configure morphMap for polymorphic relationships
        Relation::enforceMorphMap([
            'User' => User::class,
            'Party' => Party::class,
            'Candidate' => Candidate::class,
            'List' => ListEntity::class,
            'Election' => \App\Models\Election::class,
            'Voter' => \App\Models\Voter::class,
            'ElectoralZone' => \App\Models\ElectoralZone::class,
            'District' => \App\Models\District::class,
            'City' => \App\Models\City::class,
            'PollingCenter' => \App\Models\PollingCenter::class,
            'PollingStation' => \App\Models\PollingStation::class,
        ]);

        $this->configureRateLimiting();
    }

    /**
     * Configure rate limiting for the application.
     */
    protected function configureRateLimiting(): void
    {
        // General API rate limiting - 60 requests per minute per user/IP
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        // Authentication endpoints - 5 attempts per minute per IP (brute force protection)
        RateLimiter::for('auth', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip())
                ->response(function (Request $request, array $headers) {
                    return response()->json([
                        'message' => 'Too many authentication attempts. Please try again later.',
                    ], 429, $headers);
                });
        });

        // Sensitive operations - 10 requests per minute per user
        RateLimiter::for('sensitive', function (Request $request) {
            return Limit::perMinute(10)->by($request->user()?->id ?: $request->ip())
                ->response(function (Request $request, array $headers) {
                    return response()->json([
                        'message' => 'Too many requests for this operation. Please slow down.',
                    ], 429, $headers);
                });
        });

        // Vote casting - 1 attempt per minute per user (future use)
        RateLimiter::for('voting', function (Request $request) {
            return Limit::perMinute(1)->by($request->user()?->id ?: $request->ip())
                ->response(function (Request $request, array $headers) {
                    return response()->json([
                        'message' => 'Please wait before attempting another vote.',
                    ], 429, $headers);
                });
        });

        // Results calculation - 2 requests per minute (expensive operation)
        RateLimiter::for('results', function (Request $request) {
            return Limit::perMinute(2)->by($request->user()?->id ?: $request->ip())
                ->response(function (Request $request, array $headers) {
                    return response()->json([
                        'message' => 'Results calculation in progress. Please wait.',
                    ], 429, $headers);
                });
        });
    }
}
