<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class StockController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [

            new Middleware(
                'permission:stock.view',
                only: ['index', 'show']
            ),

            new Middleware(
                'permission:stock.create',
                only: ['store']
            ),

            new Middleware(
                'permission:stock.update',
                only: ['update']
            ),

            new Middleware(
                'permission:stock.delete',
                only: ['destroy']
            ),
            new Middleware(
                'permission:stock.update',
                only: ['alimenter']
            ),

        ];
    }

    protected StockService $stockService;

    public function __construct(StockService $stockService)
    {
        $this->stockService = $stockService;
    }

    public function index()
    {
        return response()->json(
            $this->stockService->getAll()
        );
    }

    public function show(int $id)
    {
        return response()->json(
            $this->stockService->getById($id)
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([

            'fournisseur_id' => 'required|exists:fournisseurs,id',

            'type' => 'required|string|max:255',

            'cout' => 'required|numeric|min:0',

            'prix' => 'required|numeric|min:0',

            'quantite_stock' => 'required|integer|min:0',

        ]);

        return response()->json(
            $this->stockService->create($data),
            201
        );
    }

    public function update(Request $request, int $id)
    {
        $data = $request->validate([

            'fournisseur_id' => 'sometimes|required|exists:fournisseurs,id',

            'type' => 'sometimes|required|string|max:255',

            'cout' => 'sometimes|required|numeric|min:0',

            'prix' => 'sometimes|required|numeric|min:0',

            'quantite_stock' => 'sometimes|required|integer|min:0',

        ]);

        return response()->json(
            $this->stockService->update($id, $data)
        );
    }
    public function alimenter(Request $request, int $id)
    {
        $data = $request->validate([
            'quantite' => 'required|integer|min:1',
        ]);

        return response()->json(
            $this->stockService->alimenter(
                $id,
                $data['quantite']
            )
        );
    }
    public function destroy(int $id)
    {
        $this->stockService->delete($id);

        return response()->json([
            'message' => 'Stock supprimé'
        ]);
    }
}
