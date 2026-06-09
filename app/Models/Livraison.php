<?php

namespace App\Models;

use App\Core\Model;

class Livraison extends Model
{
    public const STATUSES = [
        'enregistree',
        'prise_en_charge',
        'en_transit',
        'arrivee_zone',
        'livree',
        'annulee',
    ];

    public function all(array $filters = []): array
    {
        $sql = $this->baseQuery();
        $where = [];
        $params = [];

        if (!empty($filters['q'])) {
            $where[] = '(liv.numero_suivi LIKE ? OR c.nom LIKE ? OR l.nom LIKE ?)';
            $term = '%' . $filters['q'] . '%';
            array_push($params, $term, $term, $term);
        }

        if (!empty($filters['statut'])) {
            $where[] = 'liv.statut = ?';
            $params[] = $filters['statut'];
        }

        if (!empty($filters['zone'])) {
            $where[] = 'l.zone LIKE ?';
            $params[] = '%' . $filters['zone'] . '%';
        }

        if (!empty($filters['date_from'])) {
            $where[] = 'liv.date_envoi >= ?';
            $params[] = $filters['date_from'];
        }

        if (!empty($filters['date_to'])) {
            $where[] = 'liv.date_envoi <= ?';
            $params[] = $filters['date_to'];
        }

        if (!empty($where)) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        $sql .= ' ORDER BY liv.created_at DESC';

        $statement = $this->db->prepare($sql);
        $statement->execute($params);

        return $statement->fetchAll();
    }

    public function find(int $id): ?array
    {
        $statement = $this->db->prepare($this->baseQuery() . ' WHERE liv.id = ? LIMIT 1');
        $statement->execute([$id]);

        return $statement->fetch() ?: null;
    }

    public function forLivreur(int $livreurId): array
    {
        $statement = $this->db->prepare(
            $this->baseQuery() . ' WHERE liv.livreur_id = ? ORDER BY liv.created_at DESC'
        );
        $statement->execute([$livreurId]);

        return $statement->fetchAll();
    }

    public function forClient(int $clientId): array
    {
        $statement = $this->db->prepare(
            $this->baseQuery() . ' WHERE liv.client_id = ? ORDER BY liv.created_at DESC'
        );
        $statement->execute([$clientId]);

        return $statement->fetchAll();
    }

    public function create(array $data): int
    {
        $numero = $this->nextTrackingNumber();
        $statement = $this->db->prepare(
            'INSERT INTO livraisons
             (numero_suivi, client_id, livreur_id, date_envoi, date_livraison, statut, colis_desc)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $statement->execute([
            $numero,
            $data['client_id'],
            $data['livreur_id'],
            $data['date_envoi'],
            $data['date_livraison'] ?: null,
            'enregistree',
            $data['colis_desc'],
        ]);

        $id = (int) $this->db->lastInsertId();
        (new Etape())->create([
            'livraison_id' => $id,
            'statut' => 'enregistree',
            'localisation' => 'Agence centrale',
            'commentaire' => 'Livraison enregistree dans le systeme.',
            'auteur_user_id' => $_SESSION['user']['id'] ?? null,
        ]);

        return $id;
    }

    public function update(int $id, array $data): void
    {
        $statement = $this->db->prepare(
            'UPDATE livraisons
             SET client_id = ?, livreur_id = ?, date_envoi = ?, date_livraison = ?, statut = ?, colis_desc = ?
             WHERE id = ?'
        );
        $statement->execute([
            $data['client_id'],
            $data['livreur_id'],
            $data['date_envoi'],
            $data['date_livraison'] ?: null,
            $data['statut'],
            $data['colis_desc'],
            $id,
        ]);
    }

    public function late(): array
    {
        $statement = $this->db->query(
            $this->baseQuery() .
            " WHERE liv.statut NOT IN ('livree', 'annulee')
              AND liv.date_livraison IS NOT NULL
              AND liv.date_livraison < CURDATE()
              ORDER BY liv.date_livraison ASC"
        );

        return $statement->fetchAll();
    }

    public function delete(int $id): bool
    {
        try {
            // Supprimer d'abord les étapes liées
            $this->db->prepare('DELETE FROM etapes WHERE livraison_id = ?')->execute([$id]);
            $stmt = $this->db->prepare('DELETE FROM livraisons WHERE id = ?');
            $stmt->execute([$id]);
            return $stmt->rowCount() > 0;
        } catch (\Throwable $e) {
            return false;
        }
    }

    public function paginate(array $filters = [], int $page = 1, int $perPage = 15): array
    {
        $sql   = $this->baseQuery();
        $where = [];
        $params = [];

        if (!empty($filters['q'])) {
            $where[] = '(liv.numero_suivi LIKE ? OR c.nom LIKE ? OR l.nom LIKE ?)';
            $term = '%' . $filters['q'] . '%';
            array_push($params, $term, $term, $term);
        }
        if (!empty($filters['statut'])) {
            $where[] = 'liv.statut = ?';
            $params[] = $filters['statut'];
        }
        if (!empty($filters['zone'])) {
            $where[] = 'l.zone LIKE ?';
            $params[] = '%' . $filters['zone'] . '%';
        }
        if (!empty($filters['livreur_id'])) {
            $where[] = 'liv.livreur_id = ?';
            $params[] = $filters['livreur_id'];
        }
        if (!empty($filters['date_from'])) {
            $where[] = 'liv.date_envoi >= ?';
            $params[] = $filters['date_from'];
        }
        if (!empty($filters['date_to'])) {
            $where[] = 'liv.date_envoi <= ?';
            $params[] = $filters['date_to'];
        }

        $whereClause = empty($where) ? '' : ' WHERE ' . implode(' AND ', $where);

        // Count total
        $countSql  = 'SELECT COUNT(*) FROM livraisons liv JOIN clients c ON c.id = liv.client_id JOIN livreurs l ON l.id = liv.livreur_id' . $whereClause;
        $countStmt = $this->db->prepare($countSql);
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $page    = max(1, $page);
        $pages   = max(1, (int) ceil($total / $perPage));
        $page    = min($page, $pages);
        $offset  = ($page - 1) * $perPage;

        $stmt = $this->db->prepare($sql . $whereClause . ' ORDER BY liv.created_at DESC LIMIT ? OFFSET ?');
        // PDO bindValue needed for int params
        $i = 1;
        foreach ($params as $p) {
            $stmt->bindValue($i++, $p);
        }
        $stmt->bindValue($i++, $perPage, \PDO::PARAM_INT);
        $stmt->bindValue($i,   $offset,  \PDO::PARAM_INT);
        $stmt->execute();

        return [
            'items'    => $stmt->fetchAll(),
            'total'    => $total,
            'page'     => $page,
            'pages'    => $pages,
            'per_page' => $perPage,
        ];
    }

    public function zones(): array
    {
        return $this->db->query('SELECT DISTINCT zone FROM livreurs ORDER BY zone')->fetchAll();
    }

    public function updateStatus(int $id, string $status): void
    {
        $dateLivraisonSql = $status === 'livree' ? ', date_livraison = COALESCE(date_livraison, CURDATE())' : '';
        $statement = $this->db->prepare("UPDATE livraisons SET statut = ? {$dateLivraisonSql} WHERE id = ?");
        $statement->execute([$status, $id]);
    }

    public function stats(): array
    {
        $total = (int) $this->db->query('SELECT COUNT(*) FROM livraisons')->fetchColumn();
        $livrees = (int) $this->db->query("SELECT COUNT(*) FROM livraisons WHERE statut = 'livree'")->fetchColumn();
        $annulees = (int) $this->db->query("SELECT COUNT(*) FROM livraisons WHERE statut = 'annulee'")->fetchColumn();
        $enCours = max(0, $total - $livrees - $annulees);
        $retards = (int) $this->db->query(
            "SELECT COUNT(*) FROM livraisons
             WHERE statut NOT IN ('livree', 'annulee') AND date_livraison IS NOT NULL AND date_livraison < CURDATE()"
        )->fetchColumn();

        return compact('total', 'enCours', 'livrees', 'retards');
    }

    public function statsByStatus(): array
    {
        $rows = $this->db->query(
            "SELECT statut, COUNT(*) AS total FROM livraisons GROUP BY statut"
        )->fetchAll();
        $result = [];
        foreach ($rows as $r) {
            $result[$r['statut']] = (int) $r['total'];
        }
        return $result;
    }

    public function statsByZone(): array
    {
        $rows = $this->db->query(
            "SELECT l.zone, COUNT(*) AS total
             FROM livraisons liv
             JOIN livreurs l ON l.id = liv.livreur_id
             GROUP BY l.zone
             ORDER BY total DESC"
        )->fetchAll();
        return $rows;
    }

    public function statsLast7Days(): array
    {
        $rows = $this->db->query(
            "SELECT DATE(date_envoi) AS jour, COUNT(*) AS total
             FROM livraisons
             WHERE date_envoi >= CURDATE() - INTERVAL 6 DAY
             GROUP BY DATE(date_envoi)
             ORDER BY jour ASC"
        )->fetchAll();

        // Remplir les jours manquants avec 0
        $result = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = date('Y-m-d', strtotime("-{$i} days"));
            $result[$day] = 0;
        }
        foreach ($rows as $r) {
            $result[$r['jour']] = (int) $r['total'];
        }
        return $result;
    }

    private function nextTrackingNumber(): string
    {
        $nextId = (int) $this->db->query('SELECT AUTO_INCREMENT FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = "livraisons"')->fetchColumn();
        return sprintf('LTG-%s-%04d', date('Y'), max(1, $nextId));
    }

    private function baseQuery(): string
    {
        return 'SELECT liv.*, c.nom AS client_nom, c.telephone AS client_telephone, c.adresse AS client_adresse,
                       l.nom AS livreur_nom, l.telephone AS livreur_telephone, l.zone AS livreur_zone
                FROM livraisons liv
                JOIN clients c ON c.id = liv.client_id
                JOIN livreurs l ON l.id = liv.livreur_id';
    }
}
