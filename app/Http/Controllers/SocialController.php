<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class SocialController extends Controller
{
    private const ALLOWED_PROVIDERS = ['google', 'facebook'];

    public function redirect(string $provider)
    {
        abort_unless(in_array($provider, self::ALLOWED_PROVIDERS, true), 404);

        return Socialite::driver($provider)->redirect();
    }

    public function callback(string $provider)
    {
        abort_unless(in_array($provider, self::ALLOWED_PROVIDERS, true), 404);

        $socialUser = Socialite::driver($provider)->user();

        $user = $socialUser->email
            ? User::where('email', $socialUser->email)->orWhere('provider_id', $socialUser->id)->first()
            : User::where('provider_id', $socialUser->id)->first();

        if ($user) {
            $user->update([
                'name' => $user->name ?: $socialUser->name,
                'nickname' => $socialUser->nickname,
                'provider' => $provider,
                'provider_id' => $socialUser->id,
                'provider_token' => $socialUser->token,
            ]);
        } else {
            $user = User::create([
                'name' => $socialUser->name,
                'nickname' => $socialUser->nickname,
                'email' => $socialUser->email,
                'provider_id' => $socialUser->id,
                'provider_token' => $socialUser->token,
                'provider' => $provider,
                'role' => 'user',
            ]);
        }

        Auth::login($user);

        return to_route('userHome');
    }
}
