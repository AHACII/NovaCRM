<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\RevendeurService;
use Illuminate\Http\Request;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class RevendeurController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [

            new Middleware(
                'permission:revendeur.view',
                only: [
                    'index',
                    'show',
                    'mouvementsCredit',
                ]
            ),

            new Middleware(
                'permission:revendeur.create',
                only: ['store']
            ),

            new Middleware(
                'permission:revendeur.update',
                only: [
                    'update',
                    'alimenterCredit',
                ]
            ),

            new Middleware(
                'permission:revendeur.delete',
                only: ['destroy']
            ),

        ];
    }
    protected RevendeurService $revendeurService;

    public function __construct(RevendeurService $revendeurService)
    {
        $this->revendeurService = $revendeurService;
    }

    public function index()
    {
        return response()->json(
            $this->revendeurService->getAll()
        );
    }

    public function show(int $id)
    {
        return response()->json(
            $this->revendeurService->getById($id)
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|unique:revendeurs,email',
            'telephone' => 'required|string|max:50',
            'credit_disponible' => 'nullable|numeric|min:0',
        ]);

        return response()->json(
            $this->revendeurService->create($data),
            201
        );
    }

    public function update(Request $request, int $id)
    {
        $data = $request->validate([
            'nom' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:revendeurs,email,' . $id,
            'telephone' => 'sometimes|required|string|max:50',
            'credit_disponible' => 'sometimes|required|numeric|min:0',
        ]);

        return response()->json(
            $this->revendeurService->update($id, $data)
        );
    }

    public function alimenterCredit(Request $request, int $id)
    {
        $data = $request->validate([
            'montant' => 'required|numeric|min:0.01',
            'description' => 'nullable|string|max:255',
        ]);

        return response()->json(
            $this->revendeurService->alimenterCredit($id, $data)
        );
    }

    public function mouvementsCredit(int $id)
    {
        return response()->json(
            $this->revendeurService->getMouvementsCredit($id)
        );
    }

    public function destroy(int $id)
    {
        $this->revendeurService->delete($id);

        return response()->json([
            'message' => 'Revendeur supprimé'
        ]);
    }
}
