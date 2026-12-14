<?php

namespace App\Services;

use App\Models\Client;

class ClientService extends BaseService
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    public function getAll()
    {
        return Client::with([
            'abonnements.revendeur',
            'abonnements.fournisseur'
        ])->get();
    }

    public function getHistoriqueRenouvellements(int $clientId)
    {
        $client = Client::with([
            'abonnements.historiqueRenouvellements'
        ])->findOrFail($clientId);

        return $client->abonnements
            ->flatMap(function ($abonnement) {
                return $abonnement->historiqueRenouvellements->map(function ($historique) use ($abonnement) {
                    return [
                        'id' => $historique->id,
                        'reference' => $abonnement->reference,
                        'type' => $abonnement->type,
                        'ancienne_date_fin' => $historique->ancienne_date_fin,
                        'nouvelle_date_fin' => $historique->nouvelle_date_fin,
                        'date_renouvellement' => $historique->date_renouvellement,
                    ];
                });
            })
            ->sortByDesc('date_renouvellement')
            ->values();
    }

    public function getHistoriquePaiements(int $clientId)
    {
        $client = Client::with([
            'abonnements.paiements'
        ])->findOrFail($clientId);

        $paiements = $client->abonnements
            ->flatMap(function ($abonnement) {
                return $abonnement->paiements->map(function ($paiement) use ($abonnement) {
                    return [
                        'id' => $paiement->id,
                        'reference' => $paiement->reference,
                        'abonnement_reference' => $abonnement->reference,
                        'abonnement_type' => $abonnement->type,
                        'montant' => $paiement->montant,
                        'mode_paiement' => $paiement->mode_paiement,
                        'date_paiement' => $paiement->date_paiement,
                        'statut' => $paiement->statut,
                    ];
                });
            })
            ->sortByDesc('date_paiement')
            ->values();

        $totalFacture = $client->abonnements->sum('prix');

        $totalPaye = $paiements
            ->where('statut', 'Validé')
            ->sum('montant');

        $totalEnAttente = $paiements
            ->where('statut', 'En attente')
            ->sum('montant');

        $totalRembourse = $paiements
            ->where('statut', 'Remboursé')
            ->sum('montant');

        $resteAPayer = max(0, $totalFacture - $totalPaye);

        return [
            'total_facture' => $totalFacture,
            'total_paye' => $totalPaye,
            'total_en_attente' => $totalEnAttente,
            'total_rembourse' => $totalRembourse,
            'reste_a_payer' => $resteAPayer,
            'paiements' => $paiements,
        ];
    }
}
