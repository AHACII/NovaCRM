<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $modules = [

            'Dashboard' => [
                ['Voir', 'dashboard.view'],
            ],

            'Utilisateurs' => [
                ['Voir', 'user.view'],
                ['Ajouter', 'user.create'],
                ['Modifier', 'user.update'],
                ['Supprimer', 'user.delete'],
            ],

            'Clients' => [
                ['Voir', 'client.view'],
                ['Ajouter', 'client.create'],
                ['Modifier', 'client.update'],
                ['Supprimer', 'client.delete'],
            ],

            'Revendeurs' => [
                ['Voir', 'revendeur.view'],
                ['Ajouter', 'revendeur.create'],
                ['Modifier', 'revendeur.update'],
                ['Supprimer', 'revendeur.delete'],
            ],

            'Fournisseurs' => [
                ['Voir', 'fournisseur.view'],
                ['Ajouter', 'fournisseur.create'],
                ['Modifier', 'fournisseur.update'],
                ['Supprimer', 'fournisseur.delete'],
            ],

            'Abonnements' => [
                ['Voir', 'abonnement.view'],
                ['Ajouter', 'abonnement.create'],
                ['Modifier', 'abonnement.update'],
                ['Supprimer', 'abonnement.delete'],
                ['Renouveler', 'abonnement.renouveler'],
            ],
            'Stocks' => [
                ['Voir', 'stock.view'],
                ['Ajouter', 'stock.create'],
                ['Modifier', 'stock.update'],
                ['Supprimer', 'stock.delete'],
            ],

            'Paiements' => [
                ['Voir', 'paiement.view'],
                ['Ajouter', 'paiement.create'],
                ['Modifier', 'paiement.update'],
                ['Supprimer', 'paiement.delete'],
            ],

            'Rapports' => [
                ['Voir', 'rapport.view'],
                ['Exporter PDF', 'rapport.pdf'],
                ['Exporter Excel', 'rapport.excel'],
            ],

            'Notifications' => [
                ['Voir', 'notification.view'],
                ['Ajouter', 'notification.create'],
                ['Modifier', 'notification.update'],
                ['Supprimer', 'notification.delete'],
            ],

            'Relances WhatsApp' => [
                ['Voir', 'whatsapp.view'],
                ['Ajouter', 'whatsapp.create'],
                ['Modifier', 'whatsapp.update'],
                ['Supprimer', 'whatsapp.delete'],
                ['Envoyer', 'whatsapp.send'],
            ],
        ];

        foreach ($modules as $module => $actions) {

            foreach ($actions as [$action, $code]) {

                Permission::updateOrCreate(
                    ['code' => $code],
                    [
                        'module' => $module,
                        'action' => $action,
                    ]
                );
            }
        }
    }
}
