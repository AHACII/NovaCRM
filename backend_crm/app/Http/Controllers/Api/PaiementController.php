<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\PaiementService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class PaiementController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [

            new Middleware(
                'permission:paiement.view',
                only: [
                    'index',
                    'show',
                    'getByRevendeur',
                    'getByFournisseur',
                ]
            ),

            new Middleware(
                'permission:paiement.create',
                only: ['store']
            ),

            new Middleware(
                'permission:paiement.update',
                only: ['update']
            ),

            new Middleware(
                'permission:paiement.delete',
                only: ['destroy']
            ),

        ];
    }
    protected PaiementService $paiementService;

    public function __construct(PaiementService $paiementService)
    {
        $this->paiementService = $paiementService;
    }

    public function index()
    {
        return response()->json(
            $this->paiementService->getAll()
        );
    }

    public function show(int $id)
    {
        return response()->json(
            $this->paiementService->getById($id)
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([

            'abonnement_id' => 'required|exists:abonnements,id',

            'montant' => 'required|numeric|min:0',

            'mode_paiement' => 'required|string|max:255',

            'reference' => 'required|string|unique:paiements,reference',

            'date_paiement' => 'required|date',

            'statut' => 'required|string|max:100',

        ]);
        return response()->json(
            $this->paiementService->create($data),
            201
        );
    }

    public function update(Request $request, int $id)
    {
        $data = $request->validate([

            'abonnement_id' => 'sometimes|required|exists:abonnements,id',

            'montant' => 'sometimes|required|numeric|min:0',

            'mode_paiement' => 'sometimes|required|string|max:255',

            'reference' => 'sometimes|required|string|unique:paiements,reference,' . $id,

            'date_paiement' => 'sometimes|required|date',

            'statut' => 'sometimes|required|string|max:100',

        ]);

        return response()->json(
            $this->paiementService->update($id, $data)
        );
    }
    public function getByRevendeur(int $id)
    {
        return response()->json(
            $this->paiementService->getPaiementsByRevendeur($id)
        );
    }

    public function getByFournisseur(int $id)
    {
        return response()->json(
            $this->paiementService->getPaiementsByFournisseur($id)
        );
    }
    public function destroy(int $id)
    {
        $this->paiementService->delete($id);

        return response()->json([
            'message' => 'Paiement supprimé'
        ]);
    }
}
