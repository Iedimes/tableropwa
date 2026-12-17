<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Schema::defaultStringLength(191);
        Paginator::useBootstrapThree();

        Blade::directive('laravelPWA', function () {
            return "<?php echo view('modules.laravelpwa.meta', ['config' => \\App\\Support\\Pwa::manifestConfig()])->render(); ?>";
        });

        view()->composer('*', function ($view) {
            $view->with('user', Auth::user());
        });
    }
}
