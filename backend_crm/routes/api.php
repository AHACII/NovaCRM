<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\RevendeurController;
use App\Http\Controllers\Api\FournisseurController;
use App\Http\Controllers\Api\AbonnementController;
use App\Http\Controllers\Api\PaiementController;
use App\Http\Controllers\Api\StockController;
use App\Http\Controllers\Api\HistoriqueRenouvellementController;
use App\Http\Controllers\Api\MouvementCreditController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\ModeleMessageController;
use App\Http\Controllers\Api\RelanceWhatsAppController;
use App\Http\Controllers\Api\RapportController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\PermissionController;

Route::post('/login', [UserController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [UserController::class, 'logout']);

    Route::apiResource('users', UserController::class)
        ->middleware('permission:user.view');
    Route::apiResource('clients', ClientController::class);

    Route::get('clients/{id}/paiements', [ClientController::class, 'historiquePaiements']);

    Route::get(
        '/clients/{id}/renouvellements',
        [ClientController::class, 'getHistoriqueRenouvellements']
    );

    Route::apiResource('revendeurs', RevendeurController::class);
    Route::post(
        '/revendeurs/{id}/alimenter-credit',
        [RevendeurController::class, 'alimenterCredit']
    );
    Route::get(
        '/revendeurs/{id}/mouvements-credit',
        [RevendeurController::class, 'mouvementsCredit']
    );

    Route::get(
        '/fournisseurs/{id}/paiements',
        [PaiementController::class, 'getByFournisseur']
    );

    Route::get(
        '/revendeurs/{id}/paiements',
        [PaiementController::class, 'getByRevendeur']
    );

    Route::apiResource('fournisseurs', FournisseurController::class);

    Route::post(
        '/fournisseurs/{id}/alimenter-credit',
        [FournisseurController::class, 'alimenterCredit']
    );

    Route::get(
        '/fournisseurs/{id}/mouvements-credit',
        [FournisseurController::class, 'mouvementsCredit']
    );
    Route::apiResource('abonnements', AbonnementController::class);
    Route::apiResource('stocks', StockController::class);
    Route::patch(
        'stocks/{id}/alimenter',
        [StockController::class, 'alimenter']
    );
    
    Route::post(
        '/abonnements/{id}/renouveler',
        [AbonnementController::class, 'renouveler']
    );

    Route::get(
        '/abonnements/{id}/historique',
        [HistoriqueRenouvellementController::class, 'getByAbonnement']
    );
    Route::apiResource('paiements', PaiementController::class);
    Route::apiResource('historique-renouvellements', HistoriqueRenouvellementController::class);
    Route::apiResource('mouvement-credits', MouvementCreditController::class);
    Route::apiResource('notifications', NotificationController::class);
    Route::apiResource('modele-messages', ModeleMessageController::class);
    Route::apiResource('relance-whatsapp', RelanceWhatsAppController::class);

    Route::apiResource('roles', RoleController::class);

    Route::get(
        'permissions',
        [PermissionController::class, 'index']
    );


    Route::get(
        'permissions/grouped',
        [PermissionController::class, 'grouped']
    );

    Route::prefix('rapports')->group(function () {

        Route::get('/dashboard', [RapportController::class, 'dashboard']);

        Route::get('/{type}/pdf', [RapportController::class, 'exportPdf']);

        Route::get('/{type}/excel', [RapportController::class, 'exportExcel']);

        Route::get('/revenus-par-mois', [RapportController::class, 'revenusParMois']);

        Route::get('/abonnements-par-type', [RapportController::class, 'abonnementsParType']);

        Route::get('/renouvellements-par-mois', [RapportController::class, 'renouvellementsParMois']);

        Route::get('/modes-paiement', [RapportController::class, 'modesPaiement']);
    });
});
