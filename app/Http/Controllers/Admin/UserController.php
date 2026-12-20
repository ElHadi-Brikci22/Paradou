<?php
/**
 * ============================================================================
 * PARADOU POS - Gestion des Utilisateurs & Opérateurs Caisses
 * ----------------------------------------------------------------------------
 * Conçu et développé par : Hadi Brikci
 * Copyright (c) 2026 Hadi Brikci. Tous droits réservés.
 * ============================================================================
 */

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of cashier/admin accounts.
     */
    public function index()
    {
        $users = User::orderBy('role', 'asc')
            ->orderBy('name', 'asc')
            ->get();

        return view('admin.users.index', compact('users'));
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:4',
            'role' => 'required|string|in:admin,cashier',
        ]);

        // Vérification de l'unicité du mot de passe pour la connexion directe
        $allUsers = User::all();
        foreach ($allUsers as $u) {
            if (Hash::check($validated['password'], $u->password)) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['password' => 'Ce mot de passe est déjà utilisé par l\'utilisateur "' . $u->name . '". Chaque compte doit avoir un mot de passe unique.']);
            }
        }

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'Utilisateur créé avec succès.');
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $rules = [
            'name' => 'required|string|max:255',
            'email' => [
                'required', 'string', 'email', 'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'password' => 'nullable|string|min:4',
            'role' => 'required|string|in:admin,cashier',
        ];

        // L'ancien mot de passe n'est exigé QUE si l'on modifie le mot de passe d'un compte Administrateur
        if (!empty($request->password) && $user->role === 'admin') {
            $rules['current_password'] = 'required|string';
        }

        $validated = $request->validate($rules);

        // Vérification de la validité de l'ancien mot de passe pour un Admin
        if (!empty($validated['password']) && $user->role === 'admin') {
            if (!Hash::check($request->current_password, $user->password)) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['current_password' => 'L\'ancien mot de passe administrateur saisi est incorrect.']);
            }
        }

        // Vérification de l'unicité du mot de passe pour la connexion directe
        if (!empty($validated['password'])) {
            $otherUsers = User::where('id', '!=', $user->id)->get();
            foreach ($otherUsers as $u) {
                if (Hash::check($validated['password'], $u->password)) {
                    return redirect()->back()
                        ->withInput()
                        ->withErrors(['password' => 'Ce mot de passe est déjà utilisé par l\'utilisateur "' . $u->name . '". Chaque compte doit avoir un mot de passe unique.']);
                }
            }
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role = $validated['role'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('admin.users.index')
            ->with('success', 'Compte utilisateur mis à jour avec succès.');
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Prevent self-deletion
        if (Auth::id() == $user->id) {
            return redirect()->route('admin.users.index')
                ->withErrors(['error' => 'Vous ne pouvez pas supprimer votre propre compte Administrateur connecté.']);
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Utilisateur supprimé avec succès.');
    }
}
