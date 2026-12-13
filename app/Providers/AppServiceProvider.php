<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\URL;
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
        if ($this->app->environment('production') || request()->header('X-Forwarded-Proto') === 'https') {
            URL::forceScheme('https');
        }

        // Omit autocomplete="off" on hidden _token input to satisfy W3C HTML Validator.
        Blade::directive('csrf', function () {
            return '<?php echo \'<input type="hidden" name="_token" value="\' . e(csrf_token()) . \'">\'; ?>';
        });
    }
}
