<?php

namespace App\Services;

use App\Models\Paiement;
use App\Models\Abonnement;
use Illuminate\Support\Facades\DB;
use Exception;
use App\Models\MouvementCredit;
use App\Models\MouvementCreditFournisseur;


class PaiementService extends BaseService
{
    public function __construct(Paiement $paiement)
    {
        parent::__construct($paiement);
    }

    public function getAll()
    {
        return Paiement::with([
            'abonnement.client',
            'abonnement.revendeur',
            'abonnement.fournisseur',
        ])->get();
    }

    public function getById(int $id)
    {
        return Paiement::with([
            'abonnement.client',
            'abonnement.revendeur',
            'abonnement.fournisseur',
        ])->findOrFail($id);
    }

    public function create(array $data)
    {


        return DB::transaction(function () use ($data) {

            $abonnement = Abonnement::with([
                'client',
                'revendeur',
                'fournisseur'
            ])->findOrFail($data['abonnement_id']);

            if ($data['statut'] === 'Validé' && $abonnement->revendeur) {

                if ($abonnement->revendeur->credit_disponible < $abonnement->cout) {
                    throw new Exception('Le revendeur ne possède pas suffisamment de crédit.');
                }
            }

            if ($data['statut'] === 'Validé' && $abonnement->fournisseur) {

                if ($abonnement->fournisseur->credit_disponible < $abonnement->cout) {
                    throw new Exception('Le fournisseur ne possède pas suffisamment de crédit.');
                }
            }

            $paiement = Paiement::create($data);

            if ($paiement->statut === 'Validé') {

                $revendeur = $abonnement->revendeur;

                if ($revendeur) {

                    $revendeur->credit_disponible -= $abonnement->cout;
                    $revendeur->save();

                    MouvementCredit::create([
                        'revendeur_id' => $revendeur->id,
                        'type' => 'Débit',
                        'montant' => $abonnement->cout,
                        'description' => 'Paiement abonnement ' . $abonnement->reference,
                        'date_mouvement' => now(),
                    ]);
                }



                $fournisseur = $abonnement->fournisseur;

                if ($fournisseur) {

                    $fournisseur->credit_disponible -= $abonnement->cout;
                    $fournisseur->save();

                    MouvementCreditFournisseur::create([
                        'fournisseur_id' => $fournisseur->id,
                        'type' => 'Débit',
                        'montant' => $abonnement->cout,
                        'description' => 'Paiement abonnement ' . $abonnement->reference,
                        'date_mouvement' => now(),
                    ]);
                }
            }
            return $paiement->load([
                'abonnement.client',
                'abonnement.revendeur',
                'abonnement.fournisseur'
            ]);
        });
    }


    public function update(int $id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {

            $paiement = Paiement::with([
                'abonnement.revendeur',
                'abonnement.fournisseur',
            ])->findOrFail($id);

            $abonnement = $paiement->abonnement;

            $ancienStatut = $paiement->statut;
            $nouveauStatut = $data['statut'] ?? $paiement->statut;


            if ($ancienStatut === 'Validé' && $nouveauStatut !== 'Validé') {

                if ($abonnement->revendeur) {

                    $abonnement->revendeur->credit_disponible += $abonnement->cout;
                    $abonnement->revendeur->save();

                    MouvementCredit::create([
                        'revendeur_id' => $abonnement->revendeur->id,
                        'type' => 'Crédit',
                        'montant' => $abonnement->cout,
                        'description' => 'Modification du paiement ' . $paiement->reference,
                        'date_mouvement' => now(),
                    ]);
                }

                if ($abonnement->fournisseur) {

                    $abonnement->fournisseur->credit_disponible += $abonnement->cout;
                    $abonnement->fournisseur->save();

                    MouvementCreditFournisseur::create([
                        'fournisseur_id' => $abonnement->fournisseur->id,
                        'type' => 'Crédit',
                        'montant' => $abonnement->cout,
                        'description' => 'Modification du paiement ' . $paiement->reference,
                        'date_mouvement' => now(),
                    ]);
                }
            }


            if ($ancienStatut !== 'Validé' && $nouveauStatut === 'Validé') {

                if ($abonnement->revendeur) {

                    if ($abonnement->revendeur->credit_disponible < $abonnement->cout) {
                        throw new Exception('Le revendeur ne possède pas suffisamment de crédit.');
                    }

                    $abonnement->revendeur->credit_disponible -= $abonnement->cout;
                    $abonnement->revendeur->save();

                    MouvementCredit::create([
                        'revendeur_id' => $abonnement->revendeur->id,
                        'type' => 'Débit',
                        'montant' => $abonnement->cout,
                        'description' => 'Modification du paiement ' . $paiement->reference,
                        'date_mouvement' => now(),
                    ]);
                }

                if ($abonnement->fournisseur) {

                    if ($abonnement->fournisseur->credit_disponible < $abonnement->cout) {
                        throw new Exception('Le fournisseur ne possède pas suffisamment de crédit.');
                    }

                    $abonnement->fournisseur->credit_disponible -= $abonnement->cout;
                    $abonnement->fournisseur->save();

                    MouvementCreditFournisseur::create([
                        'fournisseur_id' => $abonnement->fournisseur->id,
                        'type' => 'Débit',
                        'montant' => $abonnement->cout,
                        'description' => 'Modification du paiement ' . $paiement->reference,
                        'date_mouvement' => now(),
                    ]);
                }
            }

            $paiement->update($data);

            return $paiement->fresh()->load([
                'abonnement.client',
                'abonnement.revendeur',
                'abonnement.fournisseur',
            ]);
        });
    }

    public function delete(int $id)
    {
        return DB::transaction(function () use ($id) {

            $paiement = Paiement::with([
                'abonnement.revendeur',
                'abonnement.fournisseur',
            ])->findOrFail($id);
            if ($paiement->statut === 'Validé') {

                $abonnement = $paiement->abonnement;

                $revendeur = $abonnement->revendeur;

                if ($revendeur) {

                    $revendeur->credit_disponible += $abonnement->cout;
                    $revendeur->save();

                    MouvementCredit::create([
                        'revendeur_id' => $revendeur->id,
                        'type' => 'Crédit',
                        'montant' => $abonnement->cout,
                        'description' => 'Suppression du paiement ' . $paiement->reference,
                        'date_mouvement' => now(),
                    ]);
                }
                $fournisseur = $abonnement->fournisseur;

                if ($fournisseur) {

                    $fournisseur->credit_disponible += $abonnement->cout;
                    $fournisseur->save();

                    MouvementCreditFournisseur::create([
                        'fournisseur_id' => $fournisseur->id,
                        'type' => 'Crédit',
                        'montant' => $abonnement->cout,
                        'description' => 'Suppression du paiement ' . $paiement->reference,
                        'date_mouvement' => now(),
                    ]);
                }
            }
            $paiement->delete();

            return true;
        });
    }


    public function getPaiementsByRevendeur(int $revendeurId)
    {
        return Paiement::with([
            'abonnement.client',
            'abonnement.revendeur',
        ])
            ->whereHas('abonnement', function ($query) use ($revendeurId) {
                $query->where('revendeur_id', $revendeurId);
            })
            ->orderByDesc('date_paiement')
            ->get();
    }

    public function getPaiementsByFournisseur(int $fournisseurId)
    {
        return Paiement::with([
            'abonnement.client',
            'abonnement.fournisseur',
        ])
            ->whereHas('abonnement', function ($query) use ($fournisseurId) {
                $query->where('fournisseur_id', $fournisseurId);
            })
            ->orderByDesc('date_paiement')
            ->get();
    }
}
