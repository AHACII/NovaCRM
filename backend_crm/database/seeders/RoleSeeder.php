<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Role::updateOrCreate([
            'nom' => 'Administrateur',
        ], [
            'description' => 'Accès complet à toutes les fonctionnalités',
        ]);

        $gestionnaire = Role::updateOrCreate(
            [
                'nom' => 'Gestionnaire',
            ],
            [
                'description' => 'Gestion des opérations de l\'entreprise',
            ]
        );

        $commercial = Role::updateOrCreate(
            [
                'nom' => 'Commercial',
            ],
            [
                'description' => 'Gestion des opérations commerciales',
            ]
        );

        $adminPermissions = Permission::pluck('id');

        $gestionnairePermissions = [

            'dashboard.view',

            'client.view',
            'client.create',
            'client.update',

            'revendeur.view',
            'revendeur.create',
            'revendeur.update',

            'fournisseur.view',
            'fournisseur.create',
            'fournisseur.update',

            'abonnement.view',
            'abonnement.create',
            'abonnement.update',
            'abonnement.renouveler',

            'stock.view',
            'stock.create',
            'stock.update',
            'stock.delete',

            'paiement.view',
            'paiement.create',
            'paiement.update',

            'rapport.view',
            'rapport.pdf',
            'rapport.excel',

            'notification.view',

            'whatsapp.view',
            'whatsapp.send',
        ];

        $commercialPermissions = [

            'dashboard.view',

            'client.view',
            'client.create',

            'revendeur.view',

            'abonnement.view',
            'abonnement.create',

            'stock.view',
            'stock.create',
            'stock.update',
            'stock.delete',

            'paiement.view',
            'paiement.create',

            'whatsapp.view',
            'whatsapp.send',
        ];


        $admin->permissions()->sync($adminPermissions);

        $gestionnaire->permissions()->sync(
            Permission::whereIn('code', $gestionnairePermissions)->pluck('id')
        );

        $commercial->permissions()->sync(
            Permission::whereIn('code', $commercialPermissions)->pluck('id')
        );
    }
}
