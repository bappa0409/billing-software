<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Http\Controllers\MenuController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    public function boot()
    {
        // ✅ Register the custom Oracle user provider
        Auth::provider('oracle-user', function ($app, array $config) {
            return new OracleUserProvider();
        });

        // ✅ Keep your existing view composer
        View::composer('*', function ($view) {
            $menus = MenuController::getDynamicMenu();
            $view->with('dynamicMenus', $menus);
        });
        
    }

}
