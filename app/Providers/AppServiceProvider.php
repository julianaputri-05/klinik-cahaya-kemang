<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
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
        Paginator::useBootstrapFive();

        Blade::directive('img', function (string $expression): string {
            return "<?php \$__imgPath = {$expression}; \$__imgFile = public_path(\$__imgPath); echo e(asset(\$__imgPath).(is_file(\$__imgFile) ? '?v='.filemtime(\$__imgFile) : '')); ?>";
        });
    }
}
