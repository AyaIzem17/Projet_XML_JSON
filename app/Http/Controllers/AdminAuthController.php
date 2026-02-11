<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AdminAuthController extends Controller
{
    /**
     * Affiche le formulaire de connexion admin
     */
    public function showLoginForm()
    {
        return view('admin'); 
    }

    /**
     * Traite la connexion admin
     */
    public function login(Request $request)
    {
        // Validation des champs
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Récupération des credentials
        $credentials = $request->only('email', 'password');

        // Tentative de connexion avec la garde 'admin'
        if (Auth::guard('admin')->attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            
            // Redirection vers la liste des clients après connexion
            return redirect()->route('dashboard')
                ->with('success', 'Connexion réussie ! Bienvenue .');
        }

        // Si échec de connexion
        throw ValidationException::withMessages([
            'email' => 'Email ou password incorrect.',
        ]);
    }

    /**
     * Déconnexion admin
     */
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/admin')
            ->with('success', 'Déconnexion réussie.');
    }

    /**
     * Tableau de bord admin (optionnel)
     */
    public function dashboard()
    {
        // Récupérer quelques statistiques (optionnel)
        $totalClients = \App\Models\Client::count();
        $totalComptes = \App\Models\Compte::count(); 
        $totalVirements = \App\Models\Virement::count(); 
        
        return view('admin.dashboard', compact('totalClients', 'totalComptes', 'totalVirements'));
    }

    /**
     * Affiche le profil admin (optionnel)
     */
    public function profile()
    {
        $admin = Auth::guard('admin')->user();
        return view('admin.profile', compact('admin'));
    }

    /**
     * Met à jour le profil admin (optionnel)
     */
    public function updateProfile(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:admins,email,' . $admin->id,
        ]);

        $admin->update($request->only('name', 'email'));

        return redirect()->route('admin.profile')
            ->with('success', 'Profil mis à jour avec succès.');
    }

    /**
     * Change le code secret (optionnel)
     */
    public function changeCode(Request $request)
    {
        $request->validate([
            'current_code' => 'required|string',
            'new_code' => 'required|string|min:6|confirmed',
        ]);

        $admin = Auth::guard('admin')->user();

        // Vérifier le code actuel
        if ($admin->password !== $request->current_code) {
            return back()->withErrors(['current_code' => 'Le code actuel est incorrect.']);
        }

        // Mettre à jour le code
        $admin->update([
            'password' => $request->new_code,
        ]);

        return redirect()->route('admin.profile')
            ->with('success', 'Password modifié avec succès.');
    }
}