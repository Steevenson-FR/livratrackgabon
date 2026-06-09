<?php

use App\Controllers\ApiController;
use App\Controllers\AuthController;
use App\Controllers\ClientController;
use App\Controllers\DashboardController;
use App\Controllers\ExportController;
use App\Controllers\LivreurController;
use App\Controllers\ResponsableController;

return [
    ['GET', '/', [AuthController::class, 'home']],
    ['GET', '/login', [AuthController::class, 'login']],
    ['POST', '/login', [AuthController::class, 'authenticate']],
    ['GET', '/register/client', [AuthController::class, 'registerClient']],
    ['POST', '/register/client', [AuthController::class, 'storeClientAccount']],
    ['GET', '/register/livreur', [AuthController::class, 'registerLivreur']],
    ['POST', '/register/livreur', [AuthController::class, 'storeLivreurAccount']],
    ['GET', '/logout', [AuthController::class, 'logout']],
    ['GET', '/forgot-password', [AuthController::class, 'forgotPassword']],
    ['POST', '/forgot-password', [AuthController::class, 'sendResetLink']],
    ['GET', '/reset-password', [AuthController::class, 'resetPasswordForm']],
    ['POST', '/reset-password', [AuthController::class, 'resetPassword']],

    ['GET', '/dashboard', [DashboardController::class, 'index']],

    ['GET', '/responsable/clients', [ResponsableController::class, 'clients']],
    ['POST', '/responsable/clients', [ResponsableController::class, 'storeClient']],
    ['GET', '/responsable/clients/{id}/edit', [ResponsableController::class, 'editClient']],
    ['POST', '/responsable/clients/{id}/edit', [ResponsableController::class, 'updateClient']],
    ['POST', '/responsable/clients/{id}/delete', [ResponsableController::class, 'deleteClient']],
    ['GET', '/responsable/livreurs', [ResponsableController::class, 'livreurs']],
    ['POST', '/responsable/livreurs', [ResponsableController::class, 'storeLivreur']],
    ['GET', '/responsable/livreurs/{id}/edit', [ResponsableController::class, 'editLivreur']],
    ['POST', '/responsable/livreurs/{id}/edit', [ResponsableController::class, 'updateLivreur']],
    ['POST', '/responsable/livreurs/{id}/delete', [ResponsableController::class, 'deleteLivreur']],
    ['GET', '/responsable/livraisons/export/csv', [ExportController::class, 'exportCsv']],
    ['GET', '/responsable/livraisons/export/pdf', [ExportController::class, 'exportPdf']],
    ['GET', '/responsable/livraisons', [ResponsableController::class, 'livraisons']],
    ['POST', '/responsable/livraisons', [ResponsableController::class, 'storeLivraison']],
    ['GET', '/responsable/livraisons/{id}', [ResponsableController::class, 'showLivraison']],
    ['POST', '/responsable/livraisons/{id}/delete', [ResponsableController::class, 'deleteLivraison']],
    ['POST', '/responsable/livraisons/{id}/etapes', [ResponsableController::class, 'storeEtape']],
    ['POST', '/responsable/livraisons/{id}/retard-alert', [ResponsableController::class, 'sendRetardAlert']],
    ['GET', '/responsable/livraisons/{id}/edit', [ResponsableController::class, 'editLivraison']],
    ['POST', '/responsable/livraisons/{id}/edit', [ResponsableController::class, 'updateLivraison']],

    ['GET', '/livreur/livraisons', [LivreurController::class, 'index']],
    ['GET', '/livreur/livraisons/{id}', [LivreurController::class, 'show']],
    ['POST', '/livreur/livraisons/{id}/etapes', [LivreurController::class, 'storeEtape']],

    ['GET', '/client/livraisons', [ClientController::class, 'index']],
    ['GET', '/client/livraisons/{id}', [ClientController::class, 'show']],

    ['GET', '/api/livraisons/{id}/status', [ApiController::class, 'status']],
    ['GET', '/api/livraisons/search', [ApiController::class, 'search']],
];
