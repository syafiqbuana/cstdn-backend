<?php

namespace App\Providers;

use App\Models\Album;
use App\Models\Member;
use App\Observers\AlbumObserver;
use App\Observers\MemberObserver;
use Illuminate\Support\ServiceProvider;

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
        Member::observe(MemberObserver::class);
        Album::observe(AlbumObserver::class);
    }
}
