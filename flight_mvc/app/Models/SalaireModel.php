<?php
namespace App\Models;

use PDO;

/** Salaires des chauffeurs et historique des pourcentages (tables taux_salaire, tract_chauff...). */
class SalaireModel
{
    public function __construct(private PDO $db) {}

    /**
     * Salaire journalier de chaque chauffeur.
     * Le taux utilisé est celui qui était en vigueur le jour travaillé,
     * donc modifier les pourcentages ne change pas les anciens salaires.
     */
    public function salairesParJour(): array
    {
        return $this->db->query(
            'SELECT tc.jour, c.nom AS chauffeur, t.model_tracteur, t.recette_min,
                    SUM(i.recette) AS recette,
                    CASE WHEN SUM(i.recette) >= t.recette_min
                         THEN ts.taux_haut ELSE ts.taux_bas END AS taux,
                    SUM(i.recette) *
                    CASE WHEN SUM(i.recette) >= t.recette_min
                         THEN ts.taux_haut ELSE ts.taux_bas END / 100.0 AS salaire
             FROM tract_chauff tc
             JOIN chauffeur c    ON c.id_chauffeur = tc.id_chauffeur
             JOIN tracteur t     ON t.id_tracteur  = tc.id_tracteur
             JOIN intervention i ON i.id_tract_chauff = tc.id_tract_chauff
             JOIN taux_salaire ts ON ts.date_debut <= tc.jour
                                 AND (ts.date_fin IS NULL OR ts.date_fin >= tc.jour)
             GROUP BY tc.id_tract_chauff
             ORDER BY tc.jour, c.nom'
        )->fetchAll();
    }

    public function historiqueTaux(): array
    {
        return $this->db->query('SELECT * FROM taux_salaire ORDER BY date_debut DESC')->fetchAll();
    }

    /** Taux en vigueur (celui dont date_fin est NULL). */
    public function tauxActuel(): ?array
    {
        return $this->db->query('SELECT * FROM taux_salaire WHERE date_fin IS NULL')->fetch() ?: null;
    }

    /** Ferme le taux actuel la veille de la date d'effet et ajoute le nouveau taux. */
    public function changerTaux(float $bas, float $haut, string $dateEffet): void
    {
        $veille = (new \DateTimeImmutable($dateEffet))->modify('-1 day')->format('Y-m-d');

        $this->db->beginTransaction();
        try {
            $st = $this->db->prepare('UPDATE taux_salaire SET date_fin = ? WHERE date_fin IS NULL');
            $st->execute([$veille]);

            $st = $this->db->prepare(
                'INSERT INTO taux_salaire (taux_bas, taux_haut, date_debut, date_fin) VALUES (?,?,?,NULL)'
            );
            $st->execute([$bas, $haut, $dateEffet]);
            $this->db->commit();
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
