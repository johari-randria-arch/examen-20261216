<?php
namespace App\Models;

use PDO;

/** Accès à la table panne. */
class PanneModel
{
    public function __construct(private PDO $db) {}

    /** Le tracteur est-il en panne ce jour-là ? (début et fin compris, date_fin NULL = panne en cours) */
    public function enPanne(int $idTracteur, string $jour): bool
    {
        $st = $this->db->prepare(
            'SELECT COUNT(*) FROM panne
             WHERE id_tracteur = ?
               AND date_debut <= ?
               AND (date_fin >= ? OR date_fin IS NULL)'
        );
        $st->execute([$idTracteur, $jour, $jour]);
        return (int) $st->fetchColumn() > 0;
    }
}
