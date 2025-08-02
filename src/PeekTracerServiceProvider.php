<?php

namespace ThiagoVieira\PeekTracer;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Http\Kernel;
use ThiagoVieira\PeekTracer\PeekTracerConfig;

class PeekTracerServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/Resources/config/peek-tracer.php',
            'peek-tracer'
        );

        $this->registerServices();
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/Resources/views', 'peek-tracer');

        $this->registerMiddleware();
        $this->publishConfig();
    }

    /**
     * Register the middleware.
     */
    protected function registerMiddleware(): void
    {
        if (!PeekTracerConfig::isAutoRegistrationEnabled()) {
            return;
        }

        $kernel = $this->app->make(Kernel::class);
        $kernel->pushMiddleware(PeekTracerMiddleware::class);
    }

    /**
     * Register the package services.
     */
    protected function registerServices(): void
    {
        $this->app->singleton(TemplateTracker::class);
        $this->app->singleton(DebugBarInjector::class);
        $this->app->singleton(RequestValidator::class);
    }

    /**
     * Publish configuration files.
     */
    protected function publishConfig(): void
    {
        if (!$this->app->runningInConsole()) {
            return;
        }

        $this->publishes([
            __DIR__.'/Resources/config/peek-tracer.php' => config_path('peek-tracer.php'),
        ], 'peek-tracer-config');
    }
}