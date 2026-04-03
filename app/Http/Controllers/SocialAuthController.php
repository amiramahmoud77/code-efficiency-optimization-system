<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;

class SocialAuthController extends Controller
{
    // Redirect to Provider
    public function redirectToProvider($provider)
    {
        return Socialite::driver($provider)->stateless()->redirect();
         return config("services.$provider.client_id"); 
    }

    // Callback from Provider
    public function handleProviderCallback($provider)
    {
        try {
            $socialUser = Socialite::driver($provider)->stateless()->user();

            // Find or Create User
            $user = User::updateOrCreate(
                ['email' => $socialUser->getEmail()],
                [
                    'name'              => $socialUser->getName(),
                    'provider'          => $provider,
                    'provider_id'       => $socialUser->getId(),
                    'email_verified_at' => now(),
                ]
            );

            // Create Token
            $token = $user->createToken('social-login')->plainTextToken;

            // Redirect back to frontend with token
            return redirect()->to(env('FRONTEND_URL', 'http://localhost:3000') . '/auth/callback?token=' . $token);

        } catch (\Exception $e) {
            return redirect()->to(env('FRONTEND_URL', 'http://localhost:3000') . '/login?error=social_failed');
        }
    }
}
