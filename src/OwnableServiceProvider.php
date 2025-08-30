<?php

namespace CodeKoKura\LaravelOwnable;

use CodeKoKura\LaravelOwnable\Middleware\AuthorizeOwnable;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class OwnableServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->mergeConfigFrom(__DIR__.'/../config/ownable.php', 'ownable');
    }

    public function boot()
    {
        // Publish config
        $this->publishes([
            __DIR__.'/../config/ownable.php' => config_path('ownable.php'),
        ], 'ownable-config');

        // Register middleware
        $router = $this->app['router'];
        $router->aliasMiddleware('ownable', AuthorizeOwnable::class);

        // Register Blade directives
        $this->registerBladeDirectives();
    }

    protected function registerBladeDirectives()
    {
        Blade::directive('own', function ($expression) {
            return "<?php if(app('CodeKoKura\\LaravelOwnable\\Services\\OwnableService')->canAccess({$expression})): ?>";
        });

        Blade::directive('endown', function () {
            return '<?php endif; ?>';
        });

        Blade::directive('admin', function ($expression) {
            return "<?php if(app('CodeKoKura\\LaravelOwnable\\Services\\OwnableService')->isAdmin({$expression})): ?>";
        });

        Blade::directive('endadmin', function () {
            return '<?php endif; ?>';
        });
    }
}
