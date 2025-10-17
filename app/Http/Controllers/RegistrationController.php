<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;

class RegistrationController extends Controller
{
    //
    public function HandleRegistration(RegisterRequest $request): JsonResponse
    {
        $photoPath = null;

        // Récupérer l'id du rôle depuis le nom envoyé par le frontend
        $role_input = $request->input('role');
        $role_id = Role::where('name', $role_input)->value('id');

        // Vérifier que le rôle existe
        if (!$role_id) {
            return response()->json([
                'success' => false,
                'message' => 'Le rôle spécifié est invalide.'
            ], 422);
        }

        // Gestion de l'upload de la photo si elle existe
        if ($request->hasFile('photo_path')) {
            $photoPath = $request->file('photo_path')->store('users/photos', 'public');
        }

        // Création de l'utilisateur
        $user = User::create([
            'firstname' => $request->firstname,
            'lastname' => $request->lastname,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'telephone' => $request->telephone,
            'photo_path' => $photoPath,
            'role_id' => $role_id,
            'birthdate' => $request->birthdate,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Votre compte a été créé avec succès 🎉',
            'user' => $user
        ], 201);
    }
}
