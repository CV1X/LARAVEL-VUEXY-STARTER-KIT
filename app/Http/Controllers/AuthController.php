<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect('/');
        }
        $pageConfigs = ['myLayout' => 'blank'];
        return view('content.authentications.auth-login-basic', ['pageConfigs' => $pageConfigs]);
    }

    public function login(Request $request)
    {
        $request->validate([
            'user_email' => ['required', 'email'],
            'user_password' => ['required'],
        ]);

        // Map input fields to database columns
        $credentials = [
            'user_email' => $request->user_email,
            'password' => $request->user_password,
        ];

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            
            // Store user info in session as requested
            $user = Auth::user();
            session([
                'user_id' => $user->id_user,
                'user_name' => $user->user_name,
                'user_email' => $user->user_email,
                'user_role' => $user->user_role,
                // Add permissions here if you have them, e.g., $user->permissions
            ]);

            return redirect()->intended('/');
        }

        return back()->withErrors([
            'user_email' => 'The provided credentials do not match our records.',
        ])->onlyInput('user_email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/auth/login');
    }
    
    // Implement Password Reset methods (showLinkRequestForm, sendResetLinkEmail, showResetForm, reset) using standard Laravel Password facade but mapping to 'user_email'
    public function showLinkRequestForm() {
        $pageConfigs = ['myLayout' => 'blank'];
        return view('content.authentications.auth-forgot-password-basic', ['pageConfigs' => $pageConfigs]);
    }

    public function sendResetLinkEmail(Request $request) {
        // Implementation for sending reset link
    }

    public function showResetForm(Request $request, $token = null) {
        $pageConfigs = ['myLayout' => 'blank'];
        return view('content.authentications.auth-reset-password-basic', ['token' => $token, 'email' => $request->email, 'pageConfigs' => $pageConfigs]);
    }

    public function reset(Request $request) {
        // Implementation for resetting password
    }
}
