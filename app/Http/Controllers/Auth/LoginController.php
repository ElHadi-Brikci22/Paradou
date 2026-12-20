<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

use App\Models\User;

class LoginController extends Controller
{
    /**
     * Show the login screen.
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->intended('/');
        }

        return view('auth.login');
    }

    /**
     * Handle a login request by identifying user automatically via unique password.
     */
    public function login(Request $request)
    {
        $request->validate([
            'password' => ['required', 'string'],
        ], [
            'password.required' => 'Veuillez saisir votre mot de passe ou code PIN.',
        ]);

        $inputPassword = $request->input('password');

        // Identify user based on their unique password
        $users = User::all();
        $matchedUser = null;

        foreach ($users as $user) {
            if (Hash::check($inputPassword, $user->password)) {
                $matchedUser = $user;
                break;
            }
        }

        if (!$matchedUser) {
            throw ValidationException::withMessages([
                'password' => ['Mot de passe incorrect.'],
            ]);
        }

        // Session expires when browser/app closes (never remember across sessions)
        Auth::login($matchedUser, false);
        $request->session()->regenerate();
        $request->session()->put('last_activity_time', time());
        
        $intended = session()->pull('url.intended', '/');
        if (str_contains($intended, '/option-image/') || str_contains($intended, '/api/')) {
            $intended = '/';
        }
        
        return redirect($intended);
    }

    /**
     * Log the user out of the application.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->has('expired')) {
            return redirect()->route('login', ['expired' => 1])
                ->with('warning', 'Votre session a été fermée automatiquement suite à une inactivité prolongée.');
        }

        return redirect('/login');
    }
}
