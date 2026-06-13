<?php
declare(strict_types=1);

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\Contracts\DocumentCategoryRepositoryInterface;
use App\Repositories\Contracts\DocumentRepositoryInterface;
use App\Repositories\EloquentDocumentCategoryRepository;
use App\Repositories\EloquentDocumentRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(DocumentCategoryRepositoryInterface::class, EloquentDocumentCategoryRepository::class);
        $this->app->bind(DocumentRepositoryInterface::class, EloquentDocumentRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register model observers
        if (class_exists(\App\Models\Document::class)) {
            \App\Models\Document::observe(\App\Observers\DocumentObserver::class);
        }
    }
}
