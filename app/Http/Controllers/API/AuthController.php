<?php

namespace App\Http\Controllers\API;
use Laravel\Sanctum\HasApiTokens;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
 public function login(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    $user = User::where('email', $request->email)->first();

    if (! $user || ! Hash::check($request->password, $user->password)) {
        return response()->json([
            'message' => 'Email ou mot de passe incorrect'
        ], 401);
    }

    $token = $user->createToken('API_TOKEN')->plainTextToken;

    return response()->json([
        'user' => [
            'id' => $user->id,
            'firstname' => $user->firstname,
            'lastname' => $user->lastname,
            'email' => $user->email,
            'role_id' => $user->role_id,
            'telephone' => $user->telephone,
            'photo_path' => $user->photo_path,
            'birthdate' => $user->birthdate,
            'is_active' => $user->is_active
        ],
        'token' => $token
    ]);
}


    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Déconnecté avec succès'
        ]);
    }
}
