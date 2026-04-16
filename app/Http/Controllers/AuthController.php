<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    /**
     * Afficher le formulaire de connexion
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Afficher le formulaire d'inscription
     */
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    /**
     * Traiter la connexion
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $credentials = $request->only('email', 'password');
        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            // Vérifier si l'utilisateur est actif
            if (Auth::user()->is_active === 0) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Votre compte est désactivé. Veuillez contacter l\'administrateur.',
                ]);
            }

            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'email' => 'Les identifiants fournis ne correspondent pas à nos enregistrements.',
        ])->onlyInput('email');
    }

    /**
     * Traiter l'inscription
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Vérifier si la colonne phone existe
        $hasPhoneColumn = \Schema::hasColumn('users', 'phone');
        $hasRoleColumn = \Schema::hasColumn('users', 'role');
        $hasIsActiveColumn = \Schema::hasColumn('users', 'is_active');

        $userData = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ];

        // Ajouter le téléphone seulement si la colonne existe
        if ($hasPhoneColumn && $request->filled('phone')) {
            $userData['phone'] = $request->phone;
        }

        // Ajouter le rôle par défaut si la colonne existe
        if ($hasRoleColumn) {
            $userData['role'] = 'user';
        }

        // Ajouter le statut actif si la colonne existe
        if ($hasIsActiveColumn) {
            $userData['is_active'] = true;
        }

        $user = User::create($userData);

        Auth::login($user);

        return redirect('/dashboard')->with('success', 'Inscription réussie ! Bienvenue.');
    }

    /**
     * Déconnexion
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    /**
     * Afficher le profil
     */
    public function profile()
    {
        $user = Auth::user();
        return view('auth.profile', compact('user'));
    }

    /**
     * Mettre à jour le profil
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'current_password' => 'nullable|required_with:new_password|string',
            'new_password' => 'nullable|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $data = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        // Ajouter le téléphone seulement si la colonne existe
        if (\Schema::hasColumn('users', 'phone')) {
            $data['phone'] = $request->phone;
        }

        // Changer le mot de passe si fourni
        if ($request->filled('new_password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Le mot de passe actuel est incorrect.']);
            }
            $data['password'] = Hash::make($request->new_password);
        }

        // Gérer l'avatar
        if ($request->hasFile('avatar') && \Schema::hasColumn('users', 'avatar')) {
            $request->validate([
                'avatar' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            $avatarName = time() . '.' . $request->avatar->extension();
            $request->avatar->storeAs('avatars', $avatarName, 'public');
            $data['avatar'] = 'avatars/' . $avatarName;
        }

        $user->update($data);

        return back()->with('success', 'Profil mis à jour avec succès.');
    }
}
