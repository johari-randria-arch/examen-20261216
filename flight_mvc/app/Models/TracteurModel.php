<?php
namespace App\Models;

use PDO;

/** Accès à la table tracteur. */
class TracteurModel
{
    public function __construct(private PDO $db) {}

    public function findAll(): array
    {
        return $this->db->query('SELECT * FROM tracteur ORDER BY id_tracteur')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $st = $this->db->prepare('SELECT * FROM tracteur WHERE id_tracteur = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }
}
