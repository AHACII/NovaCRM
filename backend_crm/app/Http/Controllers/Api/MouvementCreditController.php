<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\MouvementCreditService;
use Illuminate\Http\Request;

class MouvementCreditController extends Controller
{
    protected MouvementCreditService $mouvementCreditService;

    public function __construct(MouvementCreditService $mouvementCreditService)
    {
        $this->mouvementCreditService = $mouvementCreditService;
    }

    public function index()
    {
        return response()->json(
            $this->mouvementCreditService->getAll()
        );
    }

    public function show(int $id)
    {
        return response()->json(
            $this->mouvementCreditService->getById($id)
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([

            'revendeur_id' => 'required|exists:revendeurs,id',

            'type' => 'required|string|max:255',

            'montant' => 'required|numeric|min:0',

            'description' => 'nullable|string|max:255',

            'date_mouvement' => 'required|date',

        ]);

        return response()->json(
            $this->mouvementCreditService->create($data),
            201
        );
    }

    public function update(Request $request, int $id)
    {
        $data = $request->validate([

            'revendeur_id' => 'sometimes|required|exists:revendeurs,id',

            'type' => 'sometimes|required|string|max:255',

            'montant' => 'sometimes|required|numeric|min:0',

            'description' => 'nullable|string|max:255',

            'date_mouvement' => 'sometimes|required|date',

        ]);

        return response()->json(
            $this->mouvementCreditService->update($id, $data)
        );
    }

    public function destroy(int $id)
    {
        $this->mouvementCreditService->delete($id);

        return response()->json([
            'message' => 'Mouvement de crédit supprimé'
        ]);
    }
}