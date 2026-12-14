<?php

namespace App\Services;

use App\Models\Fournisseur;
use App\Models\MouvementCreditFournisseur;
use Illuminate\Support\Facades\DB;

class FournisseurService extends BaseService
{
    public function __construct(Fournisseur $fournisseur)
    {
        parent::__construct($fournisseur);
    }

    public function getAll()
    {
        return $this->model
            ->with('abonnements')
            ->get();
    }

    public function getById(int $id)
    {
        return $this->model
            ->with('abonnements')
            ->findOrFail($id);
    }

    public function alimenterCredit(int $id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {

            $fournisseur = $this->model->findOrFail($id);

            $fournisseur->credit_disponible += $data['montant'];

            $fournisseur->save();

            MouvementCreditFournisseur::create([
                'fournisseur_id' => $fournisseur->id,
                'type' => 'Alimentation',
                'montant' => $data['montant'],
                'description' => $data['description'] ?? null,
                'date_mouvement' => now()->toDateString(),
            ]);

            return $fournisseur;
        });
    }

    public function getMouvementsCredit(int $id)
    {
        $fournisseur = $this->model->findOrFail($id);

        return $fournisseur->mouvementCredits()
            ->orderByDesc('date_mouvement')
            ->orderByDesc('id')
            ->get();
    }
}