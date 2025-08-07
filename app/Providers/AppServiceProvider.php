<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Interfaces\JobPostRepositoryInterface;
use App\Repositories\EloquentJobPostRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(JobPostRepositoryInterface::class, EloquentJobPostRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
