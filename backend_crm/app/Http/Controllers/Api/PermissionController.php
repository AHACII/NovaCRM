<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\PermissionService;

class PermissionController extends Controller
{
    protected PermissionService $permissionService;

    public function __construct(PermissionService $permissionService)
    {
        $this->permissionService = $permissionService;
    }

    public function index()
    {
        return response()->json(
            $this->permissionService->getAll()
        );
    }

    public function grouped()
    {
        return response()->json(
            $this->permissionService
                ->getAll()
                ->groupBy('module')
                ->map(function ($permissions) {
                    return $permissions->map(function ($permission) {
                        return [
                            'id' => $permission->id,
                            'action' => $permission->action,
                            'code' => $permission->code,
                        ];
                    });
                })
        );
    }
}