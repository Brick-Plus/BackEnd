<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;

/**
 * US3.1 (#32) : inscription / connexion (email + mot de passe ou Google).
 */
class AuthController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8'],
            'firstName' => ['required', 'string', 'max:255'],
            'lastName' => ['required', 'string', 'max:255'],
        ]);

        abort_if(User::where('email', $data['email'])->exists(), 409, 'Un compte existe déjà avec cet email.');

        // Le rôle n'est pas fillable : un compte créé ici est toujours "customer".
        $user = User::create([
            'email' => $data['email'],
            'password' => $data['password'], // haché automatiquement (cast "hashed")
            'first_name' => $data['firstName'],
            'last_name' => $data['lastName'],
        ]);

        return $this->tokenResponse($user, 201);
    }

    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $data['email'])->first();

        if (! $user || ! $user->password || ! Hash::check($data['password'], $user->password)) {
            abort(401, 'Email ou mot de passe incorrect.');
        }

        return $this->tokenResponse($user);
    }

    /**
     * Le front récupère un idToken via Google Identity Services ; on le fait
     * vérifier par Google puis on connecte (ou crée) le compte.
     */
    public function google(Request $request): JsonResponse
    {
        $data = $request->validate(['idToken' => ['required', 'string']]);

        $response = Http::get('https://oauth2.googleapis.com/tokeninfo', ['id_token' => $data['idToken']]);
        $google = $response->json();

        if (
            $response->failed()
            || ($google['aud'] ?? null) !== config('services.google.client_id')
            || ($google['email_verified'] ?? null) !== 'true'
        ) {
            abort(401, 'Jeton Google invalide.');
        }

        $user = User::where('google_id', $google['sub'])->first()
            ?? User::where('email', $google['email'])->first();

        if ($user) {
            $user->update(['google_id' => $google['sub']]);
        } else {
            $user = User::create([
                'email' => $google['email'],
                'google_id' => $google['sub'],
                'first_name' => $google['given_name'] ?? '',
                'last_name' => $google['family_name'] ?? '',
            ]);
        }

        return $this->tokenResponse($user);
    }

    private function tokenResponse(User $user, int $status = 200): JsonResponse
    {
        return response()->json([
            'accessToken' => $user->createToken('auth')->plainTextToken,
            'role' => $user->fresh()->role,
        ], $status);
    }
}
