<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\FournisseurService;
use Illuminate\Http\Request;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class FournisseurController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [

            new Middleware(
                'permission:fournisseur.view',
                only: [
                    'index',
                    'show',
                    'mouvementsCredit',
                ]
            ),

            new Middleware(
                'permission:fournisseur.create',
                only: ['store']
            ),

            new Middleware(
                'permission:fournisseur.update',
                only: [
                    'update',
                    'alimenterCredit',
                ]
            ),

            new Middleware(
                'permission:fournisseur.delete',
                only: ['destroy']
            ),

        ];
    }
    protected FournisseurService $fournisseurService;

    public function __construct(FournisseurService $fournisseurService)
    {
        $this->fournisseurService = $fournisseurService;
    }

    public function index()
    {
        return response()->json(
            $this->fournisseurService->getAll()
        );
    }

    public function show(int $id)
    {
        return response()->json(
            $this->fournisseurService->getById($id)
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|unique:fournisseurs,email',
            'telephone' => 'required|string|max:50',
            'credit_disponible' => 'nullable|numeric|min:0',
        ]);

        return response()->json(
            $this->fournisseurService->create($data),
            201
        );
    }

    public function update(Request $request, int $id)
    {
        $data = $request->validate([
            'nom' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:fournisseurs,email,' . $id,
            'telephone' => 'sometimes|required|string|max:50',
            'credit_disponible' => 'sometimes|required|numeric|min:0',
        ]);

        return response()->json(
            $this->fournisseurService->update($id, $data)
        );
    }

    public function alimenterCredit(Request $request, int $id)
    {
        $data = $request->validate([
            'montant' => 'required|numeric|min:0.01',
            'description' => 'nullable|string|max:255',
        ]);

        return response()->json(
            $this->fournisseurService->alimenterCredit($id, $data)
        );
    }

    public function mouvementsCredit(int $id)
    {
        return response()->json(
            $this->fournisseurService->getMouvementsCredit($id)
        );
    }

    public function destroy(int $id)
    {
        $this->fournisseurService->delete($id);

        return response()->json([
            'message' => 'Fournisseur supprimé'
        ]);
    }
}
