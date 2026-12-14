<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromArray;

class RapportExport implements FromArray
{
    protected $rapport;
    protected string $type;

    public function __construct($rapport, string $type)
    {
        $this->rapport = $rapport;
        $this->type = $type;
    }

    public function array(): array
    {
        return match ($this->type) {

            'benefices' => $this->exportBenefices(),

            'ventes' => $this->exportVentes(),

            'clients-actifs' => $this->exportClientsActifs(),

            'renouvellements' => $this->exportRenouvellements(),

            'abonnements-expires' => $this->exportAbonnementsExpires(),

            'paiements-revendeurs' => $this->exportPaiementsRevendeurs(),

            'paiements-fournisseurs' => $this->exportPaiementsFournisseurs(),

            default => [
                ['Aucune donnée']
            ]

        };
    }

    /**
     * Rapport des bénéfices
     */
    private function exportBenefices(): array
    {
        return [

            ['Rapport des bénéfices'],

            [],

            ['Indicateur', 'Valeur'],

            ['Revenus', $this->rapport['revenus']],

            ['Coûts', $this->rapport['couts']],

            ['Bénéfices', $this->rapport['benefices']],

        ];
    }

    /**
     * Rapport des ventes
     */
    private function exportVentes(): array
    {
        if (!($this->rapport instanceof Collection) || $this->rapport->isEmpty()) {

            return [
                ['Aucune vente trouvée']
            ];

        }

        $rows = [];

        $rows[] = [
            'Client',
            'Revendeur',
            'Fournisseur',
            'Montant',
            'Mode de paiement',
            'Référence',
            'Date paiement',
            'Statut'
        ];

        foreach ($this->rapport as $paiement) {

            $rows[] = [

                trim(
                    optional($paiement->abonnement->client)->nom . ' ' .
                    optional($paiement->abonnement->client)->prenom
                ),
                optional($paiement->abonnement->revendeur)->nom,

                optional($paiement->abonnement->fournisseur)->nom,

                number_format($paiement->montant, 2, ',', ' ') . ' DH',

                $paiement->mode_paiement,

                $paiement->reference,

                date('d/m/Y', strtotime($paiement->date_paiement)),

                $paiement->statut

            ];

        }

        return $rows;
    }
    /**
     * Rapport des clients actifs
     */
    private function exportClientsActifs(): array
    {
        if (!($this->rapport instanceof Collection) || $this->rapport->isEmpty()) {

            return [
                ['Aucun client actif']
            ];

        }

        $rows = [];

        $rows[] = [
            'Nom',
            'Prénom',
            'Téléphone',
            'Email',
            'Ville',
            'Statut'
        ];

        foreach ($this->rapport as $client) {

            $rows[] = [

                $client->nom,

                $client->prenom,

                $client->telephone,

                $client->email,

                $client->ville,

                $client->statut

            ];

        }

        return $rows;
    }

    /**
     * Rapport des renouvellements
     */
    private function exportRenouvellements(): array
    {
        if (!($this->rapport instanceof Collection) || $this->rapport->isEmpty()) {

            return [
                ['Aucun renouvellement']
            ];

        }

        $rows = [];

        $rows[] = [
            'Client',
            'Ancienne date fin',
            'Nouvelle date fin',
            'Montant',
            'Date renouvellement'
        ];

        foreach ($this->rapport as $historique) {

            $rows[] = [

                trim(
                    optional($historique->abonnement->client)->nom . ' ' .
                    optional($historique->abonnement->client)->prenom
                ),

                date('d/m/Y', strtotime($historique->ancienne_date_fin)),

                date('d/m/Y', strtotime($historique->nouvelle_date_fin)),

                $historique->montant,

                date('d/m/Y', strtotime($historique->date_renouvellement))

            ];

        }

        return $rows;
    }

    /**
     * Rapport des abonnements expirés
     */
    private function exportAbonnementsExpires(): array
    {
        if (!($this->rapport instanceof Collection) || $this->rapport->isEmpty()) {

            return [
                ['Aucun abonnement expiré']
            ];

        }

        $rows = [];

        $rows[] = [
            'Client',
            'Revendeur',
            'Fournisseur',
            'Prix',
            'Coût',
            'Date début',
            'Date fin',
            'Statut'
        ];

        foreach ($this->rapport as $abonnement) {

            $rows[] = [

                trim(
                    optional($abonnement->client)->nom . ' ' .
                    optional($abonnement->client)->prenom
                ),

                optional($abonnement->revendeur)->nom,

                optional($abonnement->fournisseur)->nom,

                number_format($abonnement->prix, 2, ',', ' ') . ' DH',

                $abonnement->cout,

                date('d/m/Y', strtotime($abonnement->date_debut)),

                date('d/m/Y', strtotime($abonnement->date_fin)),

                $abonnement->statut

            ];

        }

        return $rows;
    }
    /**
     * Rapport des paiements revendeurs
     */
    private function exportPaiementsRevendeurs(): array
    {
        if (!($this->rapport instanceof Collection) || $this->rapport->isEmpty()) {

            return [
                ['Aucun paiement revendeur']
            ];

        }

        $rows = [];

        $rows[] = [
            'Revendeur',
            'Client',
            'Montant',
            'Mode de paiement',
            'Référence',
            'Date paiement',
            'Statut'
        ];

        foreach ($this->rapport as $paiement) {

            $rows[] = [

                optional($paiement->abonnement->revendeur)->nom,

                trim(
                    optional($paiement->abonnement->client)->nom . ' ' .
                    optional($paiement->abonnement->client)->prenom
                ),

                number_format($paiement->montant, 2, ',', ' ') . ' DH',

                $paiement->mode_paiement,

                $paiement->reference,

                date('d/m/Y', strtotime($paiement->date_paiement)),

                $paiement->statut

            ];

        }

        return $rows;
    }

    /**
     * Rapport des paiements fournisseurs
     */
    private function exportPaiementsFournisseurs(): array
    {
        if (!($this->rapport instanceof Collection) || $this->rapport->isEmpty()) {

            return [
                ['Aucun paiement fournisseur']
            ];

        }

        $rows = [];

        $rows[] = [
            'Fournisseur',
            'Client',
            'Montant',
            'Mode de paiement',
            'Référence',
            'Date paiement',
            'Statut'
        ];

        foreach ($this->rapport as $paiement) {

            $rows[] = [

                optional($paiement->abonnement->fournisseur)->nom,

                trim(
                    optional($paiement->abonnement->client)->nom . ' ' .
                    optional($paiement->abonnement->client)->prenom
                ),

                number_format($paiement->montant, 2, ',', ' ') . ' DH',

                $paiement->mode_paiement,

                $paiement->reference,

                date('d/m/Y', strtotime($paiement->date_paiement)),

                $paiement->statut

            ];

        }

        return $rows;
    }
}