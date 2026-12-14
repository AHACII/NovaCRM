<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AbonnementService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;


class AbonnementController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [

            new Middleware(
                'permission:abonnement.view',
                only: [
                    'index',
                    'show',
                ]
            ),

            new Middleware(
                'permission:abonnement.create',
                only: ['store']
            ),

            new Middleware(
                'permission:abonnement.update',
                only: ['update']
            ),

            new Middleware(
                'permission:abonnement.renouveler',
                only: ['renouveler']
            ),

            new Middleware(
                'permission:abonnement.delete',
                only: ['destroy']
            ),

        ];
    }

    protected AbonnementService $abonnementService;

    public function __construct(AbonnementService $abonnementService)
    {
        $this->abonnementService = $abonnementService;
    }

    public function index()
    {
        return response()->json(
            $this->abonnementService->getAll()
        );
    }

    public function show(int $id)
    {
        return response()->json(
            $this->abonnementService->getById($id)
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([

            'reference' => 'required|string|unique:abonnements,reference',

            'type' => 'required|string',

            'date_debut' => 'required|date',

            'date_fin' => 'required|date|after:date_debut',

            'cout' => 'required|numeric|min:0',

            'prix' => 'required|numeric|min:0',

            'statut' => 'required|string',

            'client_id' => 'required|exists:clients,id',

            'revendeur_id' => 'required|exists:revendeurs,id',

            'fournisseur_id' => 'required|exists:fournisseurs,id',

        ]);

        return response()->json(
            $this->abonnementService->create($data),
            201
        );
    }

    public function update(Request $request, int $id)
    {
        $data = $request->validate([

            'reference' => 'sometimes|required|string|unique:abonnements,reference,' . $id,

            'type' => 'sometimes|required|string',

            'date_debut' => 'sometimes|required|date',

            'date_fin' => 'sometimes|required|date|after:date_debut',

            'cout' => 'sometimes|required|numeric|min:0',

            'prix' => 'sometimes|required|numeric|min:0',

            'statut' => 'sometimes|required|string',

            'client_id' => 'sometimes|required|exists:clients,id',

            'revendeur_id' => 'sometimes|required|exists:revendeurs,id',

            'fournisseur_id' => 'sometimes|required|exists:fournisseurs,id',

        ]);

        return response()->json(
            $this->abonnementService->update($id, $data)
        );
    }
    public function renouveler(Request $request, int $id)
    {
        $data = $request->validate([

            'date_fin' => 'required|date',

        ]);

        return response()->json(
            $this->abonnementService->renouveler($id, $data)
        );
    }
    public function destroy(int $id)
    {
        $this->abonnementService->delete($id);

        return response()->json([
            'message' => 'Abonnement supprimé'
        ]);
    }
}
