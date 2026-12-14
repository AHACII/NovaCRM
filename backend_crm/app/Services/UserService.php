<?php

namespace App\Services;

use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
class UserService extends BaseService
{
    public function __construct(User $user)
    {
        parent::__construct($user);
    }

    public function login(array $credentials)
    {
        $user = User::where('email', $credentials['email'])->first();

        
        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Email ou mot de passe incorrect.'],
            ]);
        }

        
        if (!$user->actif) {
            throw ValidationException::withMessages([
                'email' => ['Votre compte est désactivé.'],
            ]);
        }

        
        $token = $user->createToken('crm-token')->plainTextToken;

        $role = Role::with('permissions')
            ->where('nom', $user->role)
            ->first();

        return [
            'user' => [
                'id' => $user->id,
                'nom' => $user->nom,
                'prenom' => $user->prenom,
                'email' => $user->email,
                'role' => $user->role,
                'actif' => $user->actif,

                'permissions' => $role
                    ? $role->permissions->pluck('code')->values()
                    : [],
            ],

            'token' => $token,
        ];
    }

    public function logout(User $user)
    {
        $user->currentAccessToken()->delete();

        return [
            'message' => 'Déconnexion réussie.',
        ];
    }
}