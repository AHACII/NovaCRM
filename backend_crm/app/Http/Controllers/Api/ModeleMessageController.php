<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ModeleMessageService;
use Illuminate\Http\Request;

class ModeleMessageController extends Controller
{
    protected ModeleMessageService $modeleMessageService;

    public function __construct(ModeleMessageService $modeleMessageService)
    {
        $this->modeleMessageService = $modeleMessageService;
    }

    public function index()
    {
        return response()->json(
            $this->modeleMessageService->getAll()
        );
    }

    public function show(int $id)
    {
        return response()->json(
            $this->modeleMessageService->getById($id)
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([

            'nom' => 'required|string|max:255',

            'contenu' => 'required|string',

        ]);

        return response()->json(
            $this->modeleMessageService->create($data),
            201
        );
    }

    public function update(Request $request, int $id)
    {
        $data = $request->validate([

            'nom' => 'sometimes|required|string|max:255',

            'contenu' => 'sometimes|required|string',

        ]);

        return response()->json(
            $this->modeleMessageService->update($id, $data)
        );
    }

    public function destroy(int $id)
    {
        $this->modeleMessageService->delete($id);

        return response()->json([
            'message' => 'Modèle de message supprimé'
        ]);
    }
}