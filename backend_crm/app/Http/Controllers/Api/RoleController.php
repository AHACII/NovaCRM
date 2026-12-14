<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Services\RoleService;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    protected RoleService $roleService;

    public function __construct(RoleService $roleService)
    {
        $this->roleService = $roleService;
    }

    public function index()
    {
        return response()->json(
            Role::with('permissions')->get()
        );
    }

    public function show(int $id)
    {
        return response()->json(
            Role::with('permissions')->findOrFail($id)
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255|unique:roles,nom',
            'description' => 'nullable|string|max:255',
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role = $this->roleService->create([
            'nom' => $data['nom'],
            'description' => $data['description'] ?? null,
        ]);

        $role->permissions()->sync(
            $data['permissions'] ?? []
        );

        return response()->json(
            $role->load('permissions'),
            201
        );
    }

    public function update(Request $request, int $id)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255|unique:roles,nom,' . $id,
            'description' => 'nullable|string|max:255',

            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role = $this->roleService->update($id, [
            'nom' => $data['nom'],
            'description' => $data['description'] ?? null,
        ]);

        $role->permissions()->sync(
            $data['permissions'] ?? []
        );

        return response()->json(
            $role->load('permissions')
        );
    }

    public function destroy(int $id)
    {
        $this->roleService->delete($id);

        return response()->json([
            'message' => 'Rôle supprimé avec succès.'
        ]);
    }

}