<?php

namespace App\Providers;

use App\Models\Cart;
use App\Models\Contact;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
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
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        View::composer('admin.layouts.master', function ($view) {
            $contacts = Cache::remember('admin_contacts_inbox', 30, function () {
                return Contact::select('contacts.message', 'contacts.title', 'contacts.created_at', 'users.name')
                    ->leftJoin('users', 'users.id', '=', 'contacts.user_id')
                    ->orderBy('contacts.created_at', 'desc')
                    ->limit(20)
                    ->get();
            });

            $view->with('contacts', $contacts);
        });

        View::composer('user.layouts.master', function ($view) {
            $cartCount = Auth::check()
                ? Cache::remember('cart_count_' . Auth::id(), 60, fn () => Cart::where('user_id', Auth::id())->count())
                : 0;

            $view->with('cartCount', $cartCount);
        });
    }
}
