<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Mailer;
use App\Models\Client;
use App\Models\Etape;
use App\Models\Livraison;
use App\Models\Livreur;

class LivreurController extends Controller
{
    public function index(): void
    {
        $user = Auth::requireRole(['livreur']);
        $livreur = (new Livreur())->findByUser((int) $user['id']);

        $this->render('livreur/index', [
            'title' => 'Mes livraisons',
            'livraisons' => $livreur ? (new Livraison())->forLivreur((int) $livreur['id']) : [],
        ]);
    }

    public function show(string $id): void
    {
        $user = Auth::requireRole(['livreur']);
        $livreur = (new Livreur())->findByUser((int) $user['id']);
        $livraison = (new Livraison())->find((int) $id);

        if (!$livreur || !$livraison || (int) $livraison['livreur_id'] !== (int) $livreur['id']) {
            flash('error', 'Livraison introuvable pour votre compte.');
            $this->redirect('/livreur/livraisons');
        }

        $this->render('livreur/show', [
            'title' => 'Suivi ' . $livraison['numero_suivi'],
            'livraison' => $livraison,
            'etapes' => (new Etape())->forLivraison((int) $id),
            'statuses' => Livraison::STATUSES,
        ]);
    }

    public function storeEtape(string $id): void
    {
        $user = Auth::requireRole(['livreur']);
        $livreur = (new Livreur())->findByUser((int) $user['id']);
        $livraison = (new Livraison())->find((int) $id);

        if (!$livreur || !$livraison || (int) $livraison['livreur_id'] !== (int) $livreur['id']) {
            flash('error', 'Livraison introuvable pour votre compte.');
            $this->redirect('/livreur/livraisons');
        }

        $statut = trim($_POST['statut'] ?? '');
        $localisation = trim($_POST['localisation'] ?? '');
        $commentaire = trim($_POST['commentaire'] ?? '');

        if (!in_array($statut, Livraison::STATUSES, true) || $localisation === '') {
            flash('error', 'Statut ou localisation invalide.');
            $this->redirect('/livreur/livraisons/' . $id);
        }

        (new Livraison())->updateStatus((int) $id, $statut);
        (new Etape())->create([
            'livraison_id'   => (int) $id,
            'statut'         => $statut,
            'localisation'   => $localisation,
            'commentaire'    => $commentaire,
            'auteur_user_id' => (int) $user['id'],
        ]);

        // Notification email au client
        $clientEmail = (new Client())->emailByLivraison((int) $id);
        if ($clientEmail) {
            Mailer::statutUpdate(
                $clientEmail,
                $livraison['client_nom'] ?? 'Client',
                $livraison['numero_suivi'],
                $statut,
                $localisation,
                $commentaire
            );
        }

        flash('success', 'Etape ajoutee et statut mis a jour.');
        $this->redirect('/livreur/livraisons/' . $id);
    }
}
