<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Client;
use App\Models\Etape;
use App\Models\Livraison;
use App\Models\Livreur;

class ApiController extends Controller
{
    public function status(string $id): void
    {
        $user = Auth::requireLogin();
        $livraison = (new Livraison())->find((int) $id);

        if (!$livraison || !$this->canSee($user, $livraison)) {
            $this->json(['error' => 'Livraison introuvable.'], 404);
            return;
        }

        $etapes = (new Etape())->forLivraison((int) $id);
        $this->json([
            'numero_suivi' => $livraison['numero_suivi'],
            'statut' => $livraison['statut'],
            'statut_label' => status_label($livraison['statut']),
            'updated_at' => $etapes[0]['date'] ?? $livraison['updated_at'],
            'etapes' => array_map(fn ($etape) => [
                'statut' => $etape['statut'],
                'statut_label' => status_label($etape['statut']),
                'date' => $etape['date'],
                'localisation' => $etape['localisation'],
                'commentaire' => $etape['commentaire'],
            ], $etapes),
        ]);
    }

    public function search(): void
    {
        Auth::requireRole(['responsable']);
        $q = trim($_GET['q'] ?? '');
        $results = (new Livraison())->all(['q' => $q]);

        $this->json([
            'items' => array_map(fn ($item) => [
                'id' => $item['id'],
                'numero_suivi' => $item['numero_suivi'],
                'client' => $item['client_nom'],
                'livreur' => $item['livreur_nom'],
                'statut' => status_label($item['statut']),
            ], $results),
        ]);
    }

    private function canSee(array $user, array $livraison): bool
    {
        if ($user['role'] === 'responsable') {
            return true;
        }

        if ($user['role'] === 'client') {
            $client = (new Client())->findByUser((int) $user['id']);
            return $client && (int) $livraison['client_id'] === (int) $client['id'];
        }

        if ($user['role'] === 'livreur') {
            $livreur = (new Livreur())->findByUser((int) $user['id']);
            return $livreur && (int) $livraison['livreur_id'] === (int) $livreur['id'];
        }

        return false;
    }
}
