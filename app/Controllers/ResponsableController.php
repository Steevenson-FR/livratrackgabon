<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Mailer;
use App\Models\Client;
use App\Models\Etape;
use App\Models\Livraison;
use App\Models\Livreur;

class ResponsableController extends Controller
{
    public function clients(): void
    {
        Auth::requireRole(['responsable']);
        $this->render('responsable/clients', [
            'title' => 'Clients',
            'clients' => (new Client())->all(),
        ]);
    }

    public function storeClient(): void
    {
        Auth::requireRole(['responsable']);
        $data = $this->required(['nom', 'telephone', 'adresse', 'username', 'password']);

        if ($data === null) {
            $this->redirect('/responsable/clients');
        }

        if (!$this->validPhone($data['telephone'])) {
            flash('error', 'Telephone invalide.');
            $this->redirect('/responsable/clients');
        }

        try {
            (new Client())->create($data);
        } catch (\Throwable $exception) {
            flash('error', 'Impossible de creer ce client. Verifiez que le nom utilisateur est unique.');
            $this->redirect('/responsable/clients');
        }

        flash('success', 'Client cree avec succes.');
        $this->redirect('/responsable/clients');
    }

    public function deleteClient(string $id): void
    {
        Auth::requireRole(['responsable']);
        if ((new Client())->delete((int) $id)) {
            flash('success', 'Client supprime.');
        } else {
            flash('error', 'Ce client ne peut pas etre supprime car il est lie a une livraison.');
        }
        $this->redirect('/responsable/clients');
    }

    public function editClient(string $id): void
    {
        Auth::requireRole(['responsable']);
        $client = (new Client())->find((int) $id);

        if (!$client) {
            flash('error', 'Client introuvable.');
            $this->redirect('/responsable/clients');
        }

        $this->render('responsable/client-edit', [
            'title' => 'Modifier client',
            'client' => $client,
        ]);
    }

    public function updateClient(string $id): void
    {
        Auth::requireRole(['responsable']);
        $data = $this->required(['nom', 'telephone', 'adresse']);

        if ($data === null) {
            $this->redirect('/responsable/clients/' . $id . '/edit');
        }

        if (!$this->validPhone($data['telephone'])) {
            flash('error', 'Telephone invalide.');
            $this->redirect('/responsable/clients/' . $id . '/edit');
        }

        (new Client())->update((int) $id, $data);
        flash('success', 'Client modifie.');
        $this->redirect('/responsable/clients');
    }

    public function livreurs(): void
    {
        Auth::requireRole(['responsable']);
        $this->render('responsable/livreurs', [
            'title' => 'Livreurs',
            'livreurs' => (new Livreur())->all(),
        ]);
    }

    public function storeLivreur(): void
    {
        Auth::requireRole(['responsable']);
        $data = $this->required(['nom', 'telephone', 'zone', 'username', 'password']);

        if ($data === null) {
            $this->redirect('/responsable/livreurs');
        }

        if (!$this->validPhone($data['telephone'])) {
            flash('error', 'Telephone invalide.');
            $this->redirect('/responsable/livreurs');
        }

        try {
            (new Livreur())->create($data);
        } catch (\Throwable $exception) {
            flash('error', 'Impossible de creer ce livreur. Verifiez que le nom utilisateur est unique.');
            $this->redirect('/responsable/livreurs');
        }

        flash('success', 'Livreur cree avec succes.');
        $this->redirect('/responsable/livreurs');
    }

    public function deleteLivreur(string $id): void
    {
        Auth::requireRole(['responsable']);
        if ((new Livreur())->delete((int) $id)) {
            flash('success', 'Livreur supprime.');
        } else {
            flash('error', 'Ce livreur ne peut pas etre supprime car il est lie a une livraison.');
        }
        $this->redirect('/responsable/livreurs');
    }

    public function editLivreur(string $id): void
    {
        Auth::requireRole(['responsable']);
        $livreur = (new Livreur())->find((int) $id);

        if (!$livreur) {
            flash('error', 'Livreur introuvable.');
            $this->redirect('/responsable/livreurs');
        }

        $this->render('responsable/livreur-edit', [
            'title' => 'Modifier livreur',
            'livreur' => $livreur,
        ]);
    }

    public function updateLivreur(string $id): void
    {
        Auth::requireRole(['responsable']);
        $data = $this->required(['nom', 'telephone', 'zone']);

        if ($data === null) {
            $this->redirect('/responsable/livreurs/' . $id . '/edit');
        }

        if (!$this->validPhone($data['telephone'])) {
            flash('error', 'Telephone invalide.');
            $this->redirect('/responsable/livreurs/' . $id . '/edit');
        }

        (new Livreur())->update((int) $id, $data);
        flash('success', 'Livreur modifie.');
        $this->redirect('/responsable/livreurs');
    }

    public function livraisons(): void
    {
        Auth::requireRole(['responsable']);
        $filters = [
            'q'          => trim($_GET['q'] ?? ''),
            'statut'     => trim($_GET['statut'] ?? ''),
            'zone'       => trim($_GET['zone'] ?? ''),
            'livreur_id' => trim($_GET['livreur_id'] ?? ''),
            'date_from'  => trim($_GET['date_from'] ?? ''),
            'date_to'    => trim($_GET['date_to'] ?? ''),
        ];
        $page     = max(1, (int) ($_GET['page'] ?? 1));
        $livModel = new Livraison();
        $paged    = $livModel->paginate($filters, $page, 15);

        $this->render('responsable/livraisons', [
            'title'     => 'Livraisons',
            'livraisons' => $paged['items'],
            'paginator' => $paged,
            'clients'   => (new Client())->all(),
            'livreurs'  => (new Livreur())->all(),
            'statuses'  => Livraison::STATUSES,
            'zones'     => $livModel->zones(),
            'filters'   => $filters,
        ]);
    }

    public function storeLivraison(): void
    {
        Auth::requireRole(['responsable']);
        $data = $this->required(['client_id', 'livreur_id', 'date_envoi', 'colis_desc']);

        if ($data === null) {
            $this->redirect('/responsable/livraisons');
        }

        $data['date_livraison'] = trim($_POST['date_livraison'] ?? '');
        try {
            $id = (new Livraison())->create($data);
        } catch (\Throwable $exception) {
            flash('error', 'Impossible de creer cette livraison.');
            $this->redirect('/responsable/livraisons');
        }

        flash('success', 'Livraison creee avec succes.');
        $this->redirect('/responsable/livraisons/' . $id);
    }

    public function showLivraison(string $id): void
    {
        Auth::requireRole(['responsable']);
        $livraison = (new Livraison())->find((int) $id);

        if (!$livraison) {
            flash('error', 'Livraison introuvable.');
            $this->redirect('/responsable/livraisons');
        }

        $this->render('responsable/livraison-show', [
            'title'     => 'Livraison ' . $livraison['numero_suivi'],
            'livraison' => $livraison,
            'etapes'    => (new Etape())->forLivraison((int) $id),
            'statuses'  => Livraison::STATUSES,
        ]);
    }

    public function editLivraison(string $id): void
    {
        Auth::requireRole(['responsable']);
        $livraison = (new Livraison())->find((int) $id);

        if (!$livraison) {
            flash('error', 'Livraison introuvable.');
            $this->redirect('/responsable/livraisons');
        }

        $this->render('responsable/livraison-edit', [
            'title' => 'Modifier livraison',
            'livraison' => $livraison,
            'clients' => (new Client())->all(),
            'livreurs' => (new Livreur())->all(),
            'statuses' => Livraison::STATUSES,
        ]);
    }

    public function updateLivraison(string $id): void
    {
        Auth::requireRole(['responsable']);
        $data = $this->required(['client_id', 'livreur_id', 'date_envoi', 'statut', 'colis_desc']);

        if ($data === null || !in_array($data['statut'], Livraison::STATUSES, true)) {
            flash('error', 'Formulaire de livraison invalide.');
            $this->redirect('/responsable/livraisons/' . $id . '/edit');
        }

        $data['date_livraison'] = trim($_POST['date_livraison'] ?? '');
        (new Livraison())->update((int) $id, $data);
        flash('success', 'Livraison modifiee.');
        $this->redirect('/responsable/livraisons/' . $id);
    }

    public function deleteLivraison(string $id): void
    {
        Auth::requireRole(['responsable']);
        if ((new Livraison())->delete((int) $id)) {
            flash('success', 'Livraison supprimee.');
        } else {
            flash('error', 'Impossible de supprimer cette livraison.');
        }
        $this->redirect('/responsable/livraisons');
    }

    public function storeEtape(string $id): void
    {
        Auth::requireRole(['responsable']);
        $livraison = (new Livraison())->find((int) $id);

        if (!$livraison) {
            flash('error', 'Livraison introuvable.');
            $this->redirect('/responsable/livraisons');
        }

        $statut       = trim($_POST['statut'] ?? '');
        $localisation = trim($_POST['localisation'] ?? '');
        $commentaire  = trim($_POST['commentaire'] ?? '');

        if (!in_array($statut, Livraison::STATUSES, true) || $localisation === '') {
            flash('error', 'Statut ou localisation invalide.');
            $this->redirect('/responsable/livraisons/' . $id);
        }

        $user = Auth::user();
        (new Livraison())->updateStatus((int) $id, $statut);
        (new Etape())->create([
            'livraison_id'   => (int) $id,
            'statut'         => $statut,
            'localisation'   => $localisation,
            'commentaire'    => $commentaire,
            'auteur_user_id' => (int) ($user['id'] ?? 0),
        ]);

        // Email notification au client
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
        $this->redirect('/responsable/livraisons/' . $id);
    }

    public function sendRetardAlert(string $id): void
    {
        Auth::requireRole(['responsable']);
        $livraison = (new Livraison())->find((int) $id);

        if (!$livraison) {
            flash('error', 'Livraison introuvable.');
            $this->redirect('/responsable/livraisons');
        }

        $clientEmail = (new Client())->emailByLivraison((int) $id);
        if ($clientEmail) {
            Mailer::retardAlert(
                $clientEmail,
                $livraison['client_nom'] ?? 'Client',
                $livraison['numero_suivi'],
                $livraison['date_livraison'] ?? ''
            );
            flash('success', 'Alerte de retard envoyee au client.');
        } else {
            flash('error', 'Aucun email disponible pour ce client.');
        }

        $this->redirect('/responsable/livraisons/' . $id);
    }

    private function required(array $fields): ?array
    {
        $data = [];

        foreach ($fields as $field) {
            $value = trim($_POST[$field] ?? '');
            if ($value === '') {
                flash('error', 'Tous les champs obligatoires doivent etre remplis.');
                return null;
            }
            $data[$field] = $value;
        }

        return $data;
    }

    private function validPhone(string $phone): bool
    {
        return (bool) preg_match('/^[0-9 +().-]{6,30}$/', $phone);
    }
}
