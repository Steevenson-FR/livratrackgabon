<?php

namespace App\Models;

use App\Core\Model;

class Livreur extends Model
{
    public function all(): array
    {
        return $this->db->query(
            'SELECT l.*, u.username
             FROM livreurs l
             JOIN users u ON u.id = l.user_id
             ORDER BY l.nom'
        )->fetchAll();
    }

    public function find(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM livreurs WHERE id = ?');
        $statement->execute([$id]);

        return $statement->fetch() ?: null;
    }

    public function findByUser(int $userId): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM livreurs WHERE user_id = ?');
        $statement->execute([$userId]);

        return $statement->fetch() ?: null;
    }

    public function create(array $data): void
    {
        $this->db->beginTransaction();

        $user = new User();
        $userId = $user->create($data['username'], $data['password'], 'livreur');

        $statement = $this->db->prepare(
            'INSERT INTO livreurs (user_id, nom, telephone, zone) VALUES (?, ?, ?, ?)'
        );
        $statement->execute([$userId, $data['nom'], $data['telephone'], $data['zone']]);

        $this->db->commit();
    }

    public function update(int $id, array $data): void
    {
        $statement = $this->db->prepare(
            'UPDATE livreurs SET nom = ?, telephone = ?, zone = ? WHERE id = ?'
        );
        $statement->execute([$data['nom'], $data['telephone'], $data['zone'], $id]);
    }

    public function delete(int $id): bool
    {
        $livreur = $this->find($id);
        if (!$livreur) {
            return false;
        }

        $count = $this->db->prepare('SELECT COUNT(*) FROM livraisons WHERE livreur_id = ?');
        $count->execute([$id]);

        if ((int) $count->fetchColumn() > 0) {
            return false;
        }

        $statement = $this->db->prepare('DELETE FROM users WHERE id = ?');
        $statement->execute([$livreur['user_id']]);

        return true;
    }
}
