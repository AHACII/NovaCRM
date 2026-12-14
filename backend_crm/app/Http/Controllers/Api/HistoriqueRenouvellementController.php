<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\HistoriqueRenouvellementService;
use Illuminate\Http\Request;

class HistoriqueRenouvellementController extends Controller
{
    protected HistoriqueRenouvellementService $historiqueRenouvellementService;

    public function __construct(HistoriqueRenouvellementService $historiqueRenouvellementService)
    {
        $this->historiqueRenouvellementService = $historiqueRenouvellementService;
    }

    public function index()
    {
        return response()->json(
            $this->historiqueRenouvellementService->getAll()
        );
    }

    public function show(int $id)
    {
        return response()->json(
            $this->historiqueRenouvellementService->getById($id)
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([

            'abonnement_id' => 'required|exists:abonnements,id',

            'date_renouvellement' => 'required|date',

            'ancienne_date_fin' => 'required|date',

            'nouvelle_date_fin' => 'required|date|after:ancienne_date_fin',

            'montant' => 'required|numeric|min:0',

        ]);

        return response()->json(
            $this->historiqueRenouvellementService->create($data),
            201
        );
    }

    public function update(Request $request, int $id)
    {
        $data = $request->validate([

            'abonnement_id' => 'sometimes|required|exists:abonnements,id',

            'date_renouvellement' => 'sometimes|required|date',

            'ancienne_date_fin' => 'sometimes|required|date',

            'nouvelle_date_fin' => 'sometimes|required|date|after:ancienne_date_fin',

            'montant' => 'sometimes|required|numeric|min:0',

        ]);

        return response()->json(
            $this->historiqueRenouvellementService->update($id, $data)
        );
    }

    public function getByAbonnement(int $id)
    {
        return response()->json(
            $this->historiqueRenouvellementService->getByAbonnement($id)
        );
    }

    public function destroy(int $id)
    {
        $this->historiqueRenouvellementService->delete($id);

        return response()->json([
            'message' => 'Historique de renouvellement supprimé'
        ]);
    }
}