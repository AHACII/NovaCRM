<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\MouvementCreditFournisseurService;
use Illuminate\Http\Request;

class MouvementCreditFournisseurController extends Controller
{
    protected MouvementCreditFournisseurService $mouvementCreditFournisseurService;

    public function __construct(MouvementCreditFournisseurService $mouvementCreditFournisseurService)
    {
        $this->mouvementCreditFournisseurService = $mouvementCreditFournisseurService;
    }

    public function index()
    {
        return response()->json(
            $this->mouvementCreditFournisseurService->getAll()
        );
    }

    public function show(int $id)
    {
        return response()->json(
            $this->mouvementCreditFournisseurService->getById($id)
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([

            'fournisseur_id' => 'required|exists:fournisseurs,id',

            'type' => 'required|string|max:255',

            'montant' => 'required|numeric|min:0',

            'description' => 'nullable|string|max:255',

            'date_mouvement' => 'required|date',

        ]);

        return response()->json(
            $this->mouvementCreditFournisseurService->create($data),
            201
        );
    }

    public function update(Request $request, int $id)
    {
        $data = $request->validate([

            'fournisseur_id' => 'sometimes|required|exists:fournisseurs,id',

            'type' => 'sometimes|required|string|max:255',

            'montant' => 'sometimes|required|numeric|min:0',

            'description' => 'nullable|string|max:255',

            'date_mouvement' => 'sometimes|required|date',

        ]);

        return response()->json(
            $this->mouvementCreditFournisseurService->update($id, $data)
        );
    }

    public function destroy(int $id)
    {
        $this->mouvementCreditFournisseurService->delete($id);

        return response()->json([
            'message' => 'Mouvement de crédit fournisseur supprimé'
        ]);
    }
}