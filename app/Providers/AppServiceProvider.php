<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use App\Models\Order;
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
/*
customer permission
*/
        Gate::define('view-customers',function($user){
            return in_array($user->role, ['admin', 'staff', 'manager']);

        });
        Gate::define('manage-customers',function($user){
            return in_array($user->role, ['admin', 'staff']);

        });
        Gate::define('delete-customers',function($user){
            return in_array($user->role, ['admin',]);

        });

/*
customer permission
*/

        Gate::define('view-orders',function($user){
            return in_array($user->role, ['admin', 'staff', 'manager']);

        });
        Gate::define('manage-orders',function($user){
            return in_array($user->role, ['admin', 'staff']);

        });
        Gate::define('delete-orders',function($user){
            return in_array($user->role, ['admin']);

        });

        Gate::define('approve-order',function($user, Order $order){
            return $user->role === 'manager' && $order->total 
            >= 1000000 && $order->status ==='pending';
        });

 /*
Admin permission
*/   

        Gate::define('view-services',function($user){
            return in_array($user->role, ['admin']);

        });
        Gate::define('manage-services',function($user){
            return in_array($user->role, ['admin']);

        });
        Gate::define('delete-services',function($user){
            return in_array($user->role, ['admin']);

        });

    }

}
