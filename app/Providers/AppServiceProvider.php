<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use Illuminate\Support\Facades\View;
use App\Models\Warehouse;
use Illuminate\Support\Facades\Schema;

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
    View::composer('layouts.sections.menu.verticalMenu', function ($view) {
        if (Schema::hasTable('warehouses')) {
            $view->with('warehouses', Warehouse::all());
        } else {
            $view->with('warehouses', collect([]));
        }
    });
  }
}
