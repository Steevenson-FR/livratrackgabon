<?php

namespace App\Models;

use App\Core\Model;

class Client extends Model
{
    public function all(): array
    {
        return $this->db->query(
            'SELECT c.*, u.username
             FROM clients c
             JOIN users u ON u.id = c.user_id
             ORDER BY c.nom'
        )->fetchAll();
    }

    public function find(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM clients WHERE id = ?');
        $statement->execute([$id]);

        return $statement->fetch() ?: null;
    }

    public function emailByLivraison(int $livraisonId): ?string
    {
        $stmt = $this->db->prepare(
            'SELECT u.email
             FROM livraisons l
             JOIN clients c ON c.id = l.client_id
             JOIN users u ON u.id = c.user_id
             WHERE l.id = ?
             LIMIT 1'
        );
        $stmt->execute([$livraisonId]);
        $row = $stmt->fetch();
        return $row ? ($row['email'] ?: null) : null;
    }

    public function findByUser(int $userId): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM clients WHERE user_id = ?');
        $statement->execute([$userId]);

        return $statement->fetch() ?: null;
    }

    public function create(array $data): void
    {
        $this->db->beginTransaction();

        $user = new User();
        $userId = $user->create($data['username'], $data['password'], 'client');

        $statement = $this->db->prepare(
            'INSERT INTO clients (user_id, nom, telephone, adresse) VALUES (?, ?, ?, ?)'
        );
        $statement->execute([$userId, $data['nom'], $data['telephone'], $data['adresse']]);

        $this->db->commit();
    }

    public function update(int $id, array $data): void
    {
        $statement = $this->db->prepare(
            'UPDATE clients SET nom = ?, telephone = ?, adresse = ? WHERE id = ?'
        );
        $statement->execute([$data['nom'], $data['telephone'], $data['adresse'], $id]);
    }

    public function delete(int $id): bool
    {
        $client = $this->find($id);
        if (!$client) {
            return false;
        }

        $count = $this->db->prepare('SELECT COUNT(*) FROM livraisons WHERE client_id = ?');
        $count->execute([$id]);

        if ((int) $count->fetchColumn() > 0) {
            return false;
        }

        $statement = $this->db->prepare('DELETE FROM users WHERE id = ?');
        $statement->execute([$client['user_id']]);

        return true;
    }
}
