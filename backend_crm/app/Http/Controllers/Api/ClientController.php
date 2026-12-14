<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ClientService;
use Illuminate\Http\Request;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class ClientController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [

            new Middleware(
                'permission:client.view',
                only: ['index', 'show', 'getHistoriqueRenouvellements', 'historiquePaiements']
            ),

            new Middleware(
                'permission:client.create',
                only: ['store']
            ),

            new Middleware(
                'permission:client.update',
                only: ['update']
            ),

            new Middleware(
                'permission:client.delete',
                only: ['destroy']
            ),

        ];
    }
    protected ClientService $clientService;

    public function __construct(ClientService $clientService)
    {
        $this->clientService = $clientService;
    }

    public function index()
    {
        return response()->json(
            $this->clientService->getAll()
        );
    }

    public function show(int $id)
    {
        return response()->json(
            $this->clientService->getById($id)
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:clients,email',
            'ville' => 'required|string|max:255',
            'telephone' => 'required|string|max:50',
            'type_identifiant' => 'required|string|max:50',
            'valeur_identifiant' => 'required|string|max:255',
            'statut' => 'required|string|max:100',
            'notes' => 'nullable|string',
        ]);

        return response()->json(
            $this->clientService->create($data),
            201
        );
    }

    public function update(Request $request, int $id)
    {
        $data = $request->validate([
            'nom' => 'sometimes|required|string|max:255',
            'prenom' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:clients,email,' . $id,
            'ville' => 'sometimes|required|string|max:255',
            'telephone' => 'sometimes|required|string|max:50',
            'type_identifiant' => 'sometimes|required|string|max:50',
            'valeur_identifiant' => 'sometimes|required|string|max:255',
            'statut' => 'sometimes|required|string|max:100',
            'notes' => 'nullable|string',
        ]);

        return response()->json(
            $this->clientService->update($id, $data)
        );
    }
    public function getHistoriqueRenouvellements(int $id)
    {
        return response()->json(
            $this->clientService->getHistoriqueRenouvellements($id)
        );
    }
    public function historiquePaiements(int $id)
    {
        return response()->json(
            $this->clientService->getHistoriquePaiements($id)
        );
    }

    public function destroy(int $id)
    {
        $this->clientService->delete($id);

        return response()->json([
            'message' => 'Client supprimé'
        ]);
    }
}
