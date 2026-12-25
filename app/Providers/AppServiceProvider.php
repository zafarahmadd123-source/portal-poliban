<?php

namespace App\Providers;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Internship;
use App\Models\Page;
use App\Models\Partner;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use App\Policies\FacilityPolicy;
use App\Policies\HeroSlidePolicy;
use App\Policies\InternshipPolicy;
use App\Policies\PagePolicy;
use App\Policies\PartnerPolicy;
use App\Policies\PostPolicy;
use App\Policies\SiteLinkPolicy;
use App\Policies\StudyProgramPolicy;
use App\Policies\TestimonialPolicy;
use App\Policies\UserPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (app()->environment('production')) {
            URL::forceScheme('https');
        }

        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Post::class, PostPolicy::class);
        Gate::policy(Partner::class, PartnerPolicy::class);
        Gate::policy(Internship::class, InternshipPolicy::class);
        Gate::policy(Page::class, PagePolicy::class);
        Gate::policy(StudyProgram::class, StudyProgramPolicy::class);
        Gate::policy(Facility::class, FacilityPolicy::class);
        Gate::policy(HeroSlide::class, HeroSlidePolicy::class);
        Gate::policy(Testimonial::class, TestimonialPolicy::class);
        Gate::policy(SiteLink::class, SiteLinkPolicy::class);

        RateLimiter::for('login', function (Request $request) {
            $key = Str::lower((string) $request->input('email')).'|'.$request->ip();

            return Limit::perMinute(5)
                ->by($key)
                ->response(function (Request $request, array $headers) {
                    $seconds = $headers['Retry-After'] ?? 60;

                    return response()->view('auth.login', [
                        'throttleMessage' => 'Terlalu banyak percobaan login. Silakan coba lagi dalam '.$seconds.' detik.',
                    ], 429, $headers);
                });
        });
    }
}
