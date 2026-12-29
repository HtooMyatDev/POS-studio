<?php

namespace App\Providers;

use App\Models\Cart;
use App\Models\Contact;
use Illuminate\Support\Facades\Auth;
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
            $contacts = Contact::select('contacts.message', 'contacts.title', 'contacts.created_at', 'users.name')
                ->leftJoin('users', 'users.id', 'contacts.user_id')
                ->get();

            $view->with('contacts', $contacts);
        });

        View::composer('user.layouts.master', function ($view) {
            $carts = Auth::check()
                ? Cart::where('user_id', Auth::id())->get()
                : collect();

            $view->with('carts', $carts);
        });


    }
}
