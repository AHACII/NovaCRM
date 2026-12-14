<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\RelanceWhatsAppService;
use Illuminate\Http\Request;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class RelanceWhatsAppController extends Controller implements HasMiddleware
{
    public static function middleware(): array
{
    return [

        new Middleware(
            'permission:whatsapp.view',
            only: [
                'index',
                'show',
            ]
        ),

        new Middleware(
            'permission:whatsapp.create',
            only: ['store']
        ),

        new Middleware(
            'permission:whatsapp.update',
            only: ['update']
        ),

        new Middleware(
            'permission:whatsapp.delete',
            only: ['destroy']
        ),

    ];
}

    protected RelanceWhatsAppService $relanceWhatsAppService;

    public function __construct(RelanceWhatsAppService $relanceWhatsAppService)
    {
        $this->relanceWhatsAppService = $relanceWhatsAppService;
    }

    public function index()
    {
        return response()->json(
            $this->relanceWhatsAppService->getAll()
        );
    }

    public function show(int $id)
    {
        return response()->json(
            $this->relanceWhatsAppService->getById($id)
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([

            'client_id' => 'required|exists:clients,id',

            'abonnement_id' => 'required|exists:abonnements,id',

            'modele_message_id' => 'required|exists:modele_messages,id',

            'date_envoi' => 'required|date',

            'statut' => 'required|string|max:100',

        ]);

        return response()->json(
            $this->relanceWhatsAppService->create($data),
            201
        );
    }

    public function update(Request $request, int $id)
    {
        $data = $request->validate([

            'client_id' => 'sometimes|required|exists:clients,id',

            'abonnement_id' => 'sometimes|required|exists:abonnements,id',

            'modele_message_id' => 'sometimes|required|exists:modele_messages,id',

            'date_envoi' => 'sometimes|required|date',

            'statut' => 'sometimes|required|string|max:100',

        ]);

        return response()->json(
            $this->relanceWhatsAppService->update($id, $data)
        );
    }

    public function destroy(int $id)
    {
        $this->relanceWhatsAppService->delete($id);

        return response()->json([
            'message' => 'Relance WhatsApp supprimée'
        ]);
    }
}