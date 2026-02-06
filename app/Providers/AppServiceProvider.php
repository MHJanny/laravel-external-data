<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Contracts\DataSourceInterface;
use App\Services\DummyJsonService;
use App\Services\JsonPlaceholderService;
use InvalidArgumentException;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(DataSourceInterface::class, function ($app) {
            $source = config('services.data_source', 'dummyjson');
            
            return match ($source) {
                'dummyjson' => new DummyJsonService(),
                'jsonplaceholder' => new JsonPlaceholderService(),
                default => throw new InvalidArgumentException("Invalid data source: {$source}"),
            };
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
