<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Client;
use App\Models\Etape;
use App\Models\Livraison;

class ClientController extends Controller
{
    public function index(): void
    {
        $user = Auth::requireRole(['client']);
        $client = (new Client())->findByUser((int) $user['id']);

        $this->render('client/index', [
            'title' => 'Mes colis',
            'livraisons' => $client ? (new Livraison())->forClient((int) $client['id']) : [],
        ]);
    }

    public function show(string $id): void
    {
        $user = Auth::requireRole(['client']);
        $client = (new Client())->findByUser((int) $user['id']);
        $livraison = (new Livraison())->find((int) $id);

        if (!$client || !$livraison || (int) $livraison['client_id'] !== (int) $client['id']) {
            flash('error', 'Livraison introuvable pour votre compte.');
            $this->redirect('/client/livraisons');
        }

        $this->render('client/show', [
            'title' => 'Colis ' . $livraison['numero_suivi'],
            'livraison' => $livraison,
            'etapes' => (new Etape())->forLivraison((int) $id),
        ]);
    }
}
