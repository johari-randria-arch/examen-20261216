<?php
namespace App\Models;

use PDO;

/** Accès aux tables intervention et tract_chauff : tout le SQL des interventions est ici. */
class InterventionModel
{
    public function __construct(private PDO $db) {}

    /** Demande 1 : par jour et par tracteur, le chauffeur, les hectares, la recette et le gasoil. */
    public function listeParJour(?string $date): array
    {
        $sql = 'SELECT tc.jour, t.model_tracteur, c.nom AS chauffeur,
                       SUM(p.surface_ha) AS hectares,
                       SUM(i.recette)    AS recette,
                       SUM(i.gasoil)     AS gasoil
                FROM tract_chauff tc
                JOIN tracteur t     ON t.id_tracteur  = tc.id_tracteur
                JOIN chauffeur c    ON c.id_chauffeur = tc.id_chauffeur
                JOIN intervention i ON i.id_tract_chauff = tc.id_tract_chauff
                JOIN parcelle p     ON p.id_parcelle  = i.id_parcelle';
        $params = [];
        if ($date !== null) {
            $sql .= ' WHERE tc.jour = ?';
            $params[] = $date;
        }
        $sql .= ' GROUP BY tc.id_tract_chauff ORDER BY tc.jour, t.id_tracteur';

        $st = $this->db->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    /** Affectation du tracteur ce jour-là (avec le nom du chauffeur), ou null. */
    public function affectationDuTracteur(int $idTracteur, string $jour): ?array
    {
        $st = $this->db->prepare(
            'SELECT tc.*, c.nom AS chauffeur FROM tract_chauff tc
             JOIN chauffeur c ON c.id_chauffeur = tc.id_chauffeur
             WHERE tc.id_tracteur = ? AND tc.jour = ?'
        );
        $st->execute([$idTracteur, $jour]);
        return $st->fetch() ?: null;
    }

    /** Affectation du chauffeur ce jour-là (avec le modèle du tracteur), ou null. */
    public function affectationDuChauffeur(int $idChauffeur, string $jour): ?array
    {
        $st = $this->db->prepare(
            'SELECT tc.*, t.model_tracteur FROM tract_chauff tc
             JOIN tracteur t ON t.id_tracteur = tc.id_tracteur
             WHERE tc.id_chauffeur = ? AND tc.jour = ?'
        );
        $st->execute([$idChauffeur, $jour]);
        return $st->fetch() ?: null;
    }

    /** Une autre intervention du même tracteur se chevauche-t-elle avec cette période ? */
    public function chevauche(int $idTracteur, string $jour, string $debut, string $fin): bool
    {
        $st = $this->db->prepare(
            'SELECT COUNT(*) FROM intervention i
             JOIN tract_chauff tc ON tc.id_tract_chauff = i.id_tract_chauff
             WHERE tc.id_tracteur = ? AND tc.jour = ?
               AND i.date_heure_debut < ? AND i.date_heure_fin > ?'
        );
        $st->execute([$idTracteur, $jour, $fin, $debut]);
        return (int) $st->fetchColumn() > 0;
    }

    /** Enregistre l'intervention (et l'affectation du jour si elle n'existe pas encore). */
    public function enregistrer(int $idTracteur, int $idChauffeur, int $idParcelle,
                                string $debut, string $fin, int $recette, int $gasoil): void
    {
        $jour = substr($debut, 0, 10);
        $this->db->beginTransaction();
        try {
            $affectation = $this->affectationDuTracteur($idTracteur, $jour);
            if ($affectation === null) {
                $st = $this->db->prepare(
                    'INSERT INTO tract_chauff (id_tracteur, id_chauffeur, jour) VALUES (?,?,?)'
                );
                $st->execute([$idTracteur, $idChauffeur, $jour]);
                $idAffectation = (int) $this->db->lastInsertId();
            } else {
                $idAffectation = (int) $affectation['id_tract_chauff'];
            }

            $st = $this->db->prepare(
                'INSERT INTO intervention
                 (id_tract_chauff, id_parcelle, date_heure_debut, date_heure_fin, recette, gasoil)
                 VALUES (?,?,?,?,?,?)'
            );
            $st->execute([$idAffectation, $idParcelle, $debut, $fin, $recette, $gasoil]);
            $this->db->commit();
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
