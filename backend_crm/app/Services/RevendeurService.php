<?php

namespace App\Services;

use App\Models\Revendeur;
use App\Models\MouvementCredit;
use Illuminate\Support\Facades\DB;

class RevendeurService extends BaseService
{
    public function __construct(Revendeur $revendeur)
    {
        parent::__construct($revendeur);
    }

    public function getAll()
    {
        return $this->model
            ->with('abonnements.client')
            ->get();
    }

    public function getById(int $id)
    {
        return $this->model
            ->with('abonnements.client')
            ->findOrFail($id);
    }

    public function alimenterCredit(int $id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {

            $revendeur = $this->model->findOrFail($id);

            $revendeur->credit_disponible += $data['montant'];

            $revendeur->save();

            MouvementCredit::create([
                'revendeur_id' => $revendeur->id,
                'type' => 'Alimentation',
                'montant' => $data['montant'],
                'description' => $data['description'] ?? null,
                'date_mouvement' => now()->toDateString(),
            ]);

            return $revendeur;
        });
    }

    public function getMouvementsCredit(int $id)
    {
        $revendeur = $this->model->findOrFail($id);

        return $revendeur->mouvementCredits()
            ->orderByDesc('date_mouvement')
            ->orderByDesc('id')
            ->get();
    }
}