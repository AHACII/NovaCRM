<?php

namespace App\Services;

use App\Models\Client;
use App\Models\Abonnement;
use App\Models\Paiement;
use App\Models\Revendeur;
use App\Models\Fournisseur;
use App\Models\HistoriqueRenouvellement;
use Carbon\Carbon;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\RapportExport;
use Maatwebsite\Excel\Facades\Excel;

class RapportService
{
    public function dashboard()
    {
        $revenus = Paiement::where('statut', 'Validé')->sum('montant');

        $couts = Abonnement::sum('cout');

        return [

            'total_clients' => Client::count(),

            'abonnements_actifs' =>
                Abonnement::where('statut', 'Actif')->count(),

            'abonnements_expires' =>
                Abonnement::where('date_fin', '<', Carbon::today())->count(),

            'abonnements_expirant_bientot' =>
                Abonnement::whereBetween(
                    'date_fin',
                    [
                        Carbon::today(),
                        Carbon::today()->addDays(7)
                    ]
                )->count(),

            'revenus' => $revenus,

            'couts' => $couts,

            'benefices' => $revenus - $couts,

            'credit_revendeurs' =>
                Revendeur::sum('credit_disponible'),

            'credit_fournisseurs' =>
                Fournisseur::sum('credit_disponible'),

        ];
    }

    public function rapportVentes()
    {
        return Paiement::with([
            'abonnement.client',
            'abonnement.revendeur',
            'abonnement.fournisseur'
        ])
            ->where('statut', 'Validé')
            ->orderByDesc('date_paiement')
            ->get();
    }

    public function rapportBenefices()
    {
        $revenus = Paiement::where('statut', 'Validé')->sum('montant');

        $couts = Abonnement::sum('cout');

        return [

            'revenus' => $revenus,

            'couts' => $couts,

            'benefices' => $revenus - $couts

        ];
    }

    public function rapportRenouvellements()
    {
        return HistoriqueRenouvellement::with([
            'abonnement.client'
        ])
            ->latest()
            ->get();
    }

    public function rapportClientsActifs()
    {
        return Client::where('statut', 'Actif')
            ->orderBy('nom')
            ->get();
    }

    public function rapportAbonnementsExpires()
    {
        return Abonnement::with([
            'client',
            'revendeur',
            'fournisseur'
        ])
            ->where('date_fin', '<', Carbon::today())
            ->orderBy('date_fin')
            ->get();
    }

    public function rapportPaiementsRevendeurs()
    {
        return Paiement::with([
            'abonnement.client',
            'abonnement.revendeur'
        ])
            ->where('statut', 'Validé')
            ->whereHas('abonnement', function ($query) {
                $query->whereNotNull('revendeur_id');
            })
            ->orderByDesc('date_paiement')
            ->get();
    }

    public function rapportPaiementsFournisseurs()
    {
        return Paiement::with([
            'abonnement.client',
            'abonnement.fournisseur'
        ])
            ->where('statut', 'Validé')
            ->whereHas('abonnement', function ($query) {
                $query->whereNotNull('fournisseur_id');
            })
            ->orderByDesc('date_paiement')
            ->get();
    }
    public function revenusParMois()
    {
        return Paiement::selectRaw("
            MONTH(date_paiement) as mois,
            SUM(montant) as total
        ")
            ->where('statut', 'Validé')
            ->groupByRaw('MONTH(date_paiement)')
            ->orderByRaw('MONTH(date_paiement)')
            ->get();
    }

    public function abonnementsParType()
    {
        return Abonnement::selectRaw("
            type,
            COUNT(*) as total
        ")
            ->groupBy('type')
            ->orderBy('type')
            ->get();
    }

    public function renouvellementsParMois()
    {
        return HistoriqueRenouvellement::selectRaw("
            MONTH(date_renouvellement) as mois,
            COUNT(*) as total
        ")
            ->groupByRaw('MONTH(date_renouvellement)')
            ->orderByRaw('MONTH(date_renouvellement)')
            ->get();
    }
    public function modesPaiement()
    {
        return Paiement::selectRaw("
            mode_paiement,
            COUNT(*) as total
        ")
            ->groupBy('mode_paiement')
            ->orderBy('mode_paiement')
            ->get();
    }
    
    public function getRapport(string $type)
    {
        return match ($type) {

            'ventes' => $this->rapportVentes(),

            'benefices' => $this->rapportBenefices(),

            'renouvellements' => $this->rapportRenouvellements(),

            'clients-actifs' => $this->rapportClientsActifs(),

            'abonnements-expires' => $this->rapportAbonnementsExpires(),

            'paiements-revendeurs' => $this->rapportPaiementsRevendeurs(),

            'paiements-fournisseurs' => $this->rapportPaiementsFournisseurs(),

            default => $this->dashboard(),

        };
    }

    public function exportPdf(string $type)
    {
        $rapport = $this->getRapport($type);

        $pdf = Pdf::loadView('rapport', [

            'rapport' => $rapport,

            'type' => $type

        ]);

        return $pdf->download("rapport_{$type}.pdf");
    }

    public function exportExcel(string $type)
    {
        return Excel::download(

            new RapportExport($this->getRapport($type), $type),

            "rapport_{$type}.xlsx"

        );
    }
}