<?php

namespace App\Services;

use App\Models\Stock;

use Illuminate\Support\Facades\DB;

class StockService extends BaseService
{
    public function __construct(Stock $stock)
    {
        parent::__construct($stock);
    }

    public function getAll()
    {
        return Stock::with('fournisseur')->get();
    }

    public function getById(int $id)
    {
        return Stock::with('fournisseur')->findOrFail($id);
    }

    public function create(array $data)
    {
        return Stock::create($data)->load('fournisseur');
    }

    public function update(int $id, array $data)
    {
        $stock = Stock::findOrFail($id);

        $stock->update($data);

        return $stock->fresh()->load('fournisseur');
    }
    public function alimenter(int $id, int $quantite)
    {
        return DB::transaction(function () use ($id, $quantite) {

            if ($quantite <= 0) {
                throw new \Exception('La quantité doit être supérieure à 0.');
            }

            $stock = Stock::findOrFail($id);

            $stock->increment('quantite_stock', $quantite);

            return $stock->fresh()->load('fournisseur');
        });
    }
    public function delete(int $id)
    {
        $stock = Stock::findOrFail($id);

        $stock->delete();

        return true;
    }
}
