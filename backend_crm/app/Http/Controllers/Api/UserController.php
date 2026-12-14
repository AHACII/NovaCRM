<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class UserController extends Controller implements HasMiddleware
{

 public static function middleware(): array
    {
        return [

            new Middleware(
                'permission:user.view',
                only: ['index', 'show']
            ),

            new Middleware(
                'permission:user.create',
                only: ['store']
            ),

            new Middleware(
                'permission:user.update',
                only: ['update']
            ),

            new Middleware(
                'permission:user.delete',
                only: ['destroy']
            ),

        ];
    }

    protected UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function index()
    {
        return response()->json(
            $this->userService->getAll()
        );
    }

    public function show(int $id)
    {
        return response()->json(
            $this->userService->getById($id)
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'required|in:Administrateur,Gestionnaire,Commercial',
            'actif' => 'required|boolean',
        ]);

        $data['password'] = Hash::make($data['password']);

        return response()->json(
            $this->userService->create($data),
            201
        );
    }
    public function update(Request $request, int $id)
    {
        $data = $request->validate([
            'nom' => 'sometimes|required|string|max:255',
            'prenom' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:users,email,' . $id,
            'password' => 'nullable|min:6',
            'role' => 'sometimes|required|string',
            'actif' => 'sometimes|required|boolean',
        ]);

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        return response()->json(
            $this->userService->update($id, $data)
        );
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        return response()->json(
            $this->userService->login($credentials)
        );
    }

    public function logout(Request $request)
    {
        return response()->json(
            $this->userService->logout($request->user())
        );
    }

    public function destroy(int $id)
    {
        $this->userService->delete($id);

        return response()->json([
            'message' => 'Utilisateur supprimé'
        ]);
    }
}