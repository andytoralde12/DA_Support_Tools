<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }
   
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            // $allowedDomain = 'intercommerce.com.ph'; 
            // $userDomain = explode('@', $googleUser->getEmail())[1] ?? '';

            // if (strtolower($userDomain) !== strtolower($allowedDomain)) {
            //     Session::flash('toast', [
            //         'type' => 'error',
            //         'message' => 'Your email domain is not authorized to access this application.'
            //     ]);
            //     return redirect()->route('login');
            // }

            // Find or create user
            $user = User::updateOrCreate(
                ['email' => $googleUser->getEmail()], // Match by email
                [
                    'name' => $googleUser->getName(),
                    'google_id' => $googleUser->getId(), // Update google_id
                    'email_verified_at' => now(),
                ]
            );

            // Only assign default role if user has NO roles
            if (!$user->hasAnyRole(['sad', 'csl', 'csa'])) {
                $user->assignRole('csa'); // Default role for new users
            }

            Auth::login($user);

            Session::flash('toast', [
                'type' => 'success', 
                'message' => 'Welcome, ' . $user->name . '!'
            ]);
            return redirect()->route('dashboard.home');

        } catch (\Exception $e) {
            Session::flash('toast', [
                'type' => 'error', 
                'message' => 'Authentication failed. Please try again.'
            ]);
            return redirect()->route('login');
        }
    }

    public function showLoginForm()
    {
        if (auth()->check()) {
            return redirect()->route('dashboard.home');
        }
        
        return view('auth.login');
    }
    
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
