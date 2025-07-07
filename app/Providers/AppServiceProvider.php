<?php

namespace App\Providers;

use App\Models\Cart;
use App\Models\Contact;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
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
        Paginator::useBootstrap();

        View::composer("*", function ($view) {

            $contacts = Contact::select('contacts.message', 'contacts.title', 'contacts.created_at', "users.name")
                ->leftJoin('users', 'users.id', 'contacts.user_id')
                ->get();

            $carts = Cart::get();

            $view->with(['contacts' => $contacts, 'carts' => $carts]);
        });


    }
}
