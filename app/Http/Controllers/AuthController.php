<?php
namespace App\Http\Controllers;

use App\Models\Administrateur;
use App\Models\Employe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // ════════════════════════════════════════════════
    //  INSCRIPTION
    // ════════════════════════════════════════════════
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:100',
            'email'     => 'required|email',
            'password'  => 'required|min:6|confirmed',
            'poste'     => 'nullable|string|max:100',
            'telephone' => 'nullable|string|max:20',
            'role'      => 'required|in:admin,employe',
        ], [
            'name.required'      => 'Le nom est obligatoire.',
            'email.required'     => 'L\'email est obligatoire.',
            'password.required'  => 'Le mot de passe est obligatoire.',
            'password.min'       => 'Le mot de passe doit contenir au moins 6 caractères.',
            'password.confirmed' => 'Les mots de passe ne correspondent pas.',
            'role.required'      => 'Veuillez choisir un rôle.',
        ]);

        if ($request->role === 'admin') {
            if (Administrateur::where('email', $request->email)->exists()) {
                return back()->withErrors(['email' => 'Cet email est déjà utilisé.'])->withInput();
            }

            $admin = Administrateur::create([
                'name'      => $request->name,
                'email'     => $request->email,
                'password'  => Hash::make($request->password),
                'poste'     => $request->poste ?? 'Administrateur',
                'telephone' => $request->telephone,
            ]);

            Auth::guard('admin')->login($admin);

            return redirect()->route('admin.dashboard')
                             ->with('success', 'Bienvenue, ' . $admin->name . ' ! 👑');

        } else {
            if (Employe::where('email', $request->email)->exists()) {
                return back()->withErrors(['email' => 'Cet email est déjà utilisé.'])->withInput();
            }

            $employe = Employe::create([
                'name'      => $request->name,
                'email'     => $request->email,
                'password'  => Hash::make($request->password),
                'poste'     => $request->poste,
                'telephone' => $request->telephone,
            ]);

            Auth::guard('employe')->login($employe);

            return redirect()->route('employe.dashboard')
                             ->with('success', 'Bienvenue, ' . $employe->name . ' ! 👤');
        }
    }

    // ════════════════════════════════════════════════
    //  CONNEXION
    // ════════════════════════════════════════════════
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
            'role'     => 'required|in:admin,employe',
        ], [
            'email.required'    => 'L\'email est obligatoire.',
            'password.required' => 'Le mot de passe est obligatoire.',
            'role.required'     => 'Veuillez choisir votre rôle.',
        ]);

        $credentials = $request->only('email', 'password');
        $remember    = $request->boolean('remember');

        if ($request->role === 'admin') {
            // Tentative de connexion Admin
            if (Auth::guard('admin')->attempt($credentials, $remember)) {
                $request->session()->regenerate();
                $admin = Auth::guard('admin')->user();

                return redirect()->route('admin.dashboard')
                                 ->with('success', 'Bon retour, ' . $admin->name . ' ! 👑');
            }
        } else {
            // Tentative de connexion Employé
            if (Auth::guard('employe')->attempt($credentials, $remember)) {
                $request->session()->regenerate();
                $employe = Auth::guard('employe')->user();

                return redirect()->route('employe.dashboard')
                                 ->with('success', 'Bon retour, ' . $employe->name . ' ! 👤');
            }
        }

        // Si échec de connexion
        return back()->withErrors([
            'email' => 'Email ou mot de passe incorrect.',
        ])->withInput($request->only('email', 'role'));
    }

    // ════════════════════════════════════════════════
    //  DÉCONNEXION
    // ════════════════════════════════════════════════
    public function logout(Request $request)
    {
        if (Auth::guard('admin')->check()) {
            Auth::guard('admin')->logout();
        } elseif (Auth::guard('employe')->check()) {
            Auth::guard('employe')->logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
                         ->with('success', 'Vous êtes déconnecté.');
    }
}
