<?php

namespace App\Models;

use App\Core\Model;

class Etape extends Model
{
    public function forLivraison(int $livraisonId): array
    {
        $statement = $this->db->prepare(
            'SELECT e.*, u.username AS auteur
             FROM etapes e
             LEFT JOIN users u ON u.id = e.auteur_user_id
             WHERE e.livraison_id = ?
             ORDER BY e.date DESC, e.id DESC'
        );
        $statement->execute([$livraisonId]);

        return $statement->fetchAll();
    }

    public function create(array $data): void
    {
        $statement = $this->db->prepare(
            'INSERT INTO etapes (livraison_id, statut, date, localisation, commentaire, auteur_user_id)
             VALUES (?, ?, NOW(), ?, ?, ?)'
        );
        $statement->execute([
            $data['livraison_id'],
            $data['statut'],
            $data['localisation'],
            $data['commentaire'],
            $data['auteur_user_id'],
        ]);
    }
}
