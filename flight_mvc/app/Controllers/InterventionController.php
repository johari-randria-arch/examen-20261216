<?php
namespace App\Controllers;

use App\Models\ChauffeurModel;
use App\Models\InterventionModel;
use App\Models\PanneModel;
use App\Models\ParcelleModel;
use App\Models\TracteurModel;
use Flight;

/** Page 1 : formulaire de saisie d'une intervention. */
class InterventionController
{
    public function form(): void
    {
        $this->afficherFormulaire([], []);
    }

    public function store(): void
    {
        $data = Flight::request()->data;
        $db = Flight::db();
        $errors = [];

        $old = [
            'tracteur'  => (string) $data->tracteur,
            'chauffeur' => (string) $data->chauffeur,
            'parcelle'  => (string) $data->parcelle,
            'debut'     => (string) $data->debut,
            'fin'       => (string) $data->fin,
            'recette'   => (string) $data->recette,
            'gasoil'    => (string) $data->gasoil,
        ];

        // 1. Les champs obligatoires et leur format
        $tracteur  = ctype_digit($old['tracteur'])  ? (new TracteurModel($db))->find((int) $old['tracteur'])   : null;
        $chauffeur = ctype_digit($old['chauffeur']) ? (new ChauffeurModel($db))->find((int) $old['chauffeur']) : null;
        $parcelle  = ctype_digit($old['parcelle'])  ? (new ParcelleModel($db))->find((int) $old['parcelle'])   : null;
        if ($tracteur === null)  { $errors[] = 'Choisissez un tracteur.'; }
        if ($chauffeur === null) { $errors[] = 'Choisissez un chauffeur.'; }
        if ($parcelle === null)  { $errors[] = 'Choisissez une parcelle.'; }

        $debut = $this->lireDateHeure($old['debut']);
        $fin   = $this->lireDateHeure($old['fin']);
        if ($debut === null) { $errors[] = 'La date et l\'heure de début sont invalides.'; }
        if ($fin === null)   { $errors[] = 'La date et l\'heure de fin sont invalides.'; }

        if (!ctype_digit($old['recette'])) { $errors[] = 'La recette doit être un nombre entier positif ou nul (en Ar).'; }
        if (!ctype_digit($old['gasoil']))  { $errors[] = 'Le gasoil doit être un nombre entier positif ou nul (en Ar).'; }

        // 2. Les dates
        if ($debut !== null && $fin !== null) {
            if ($fin <= $debut) {
                $errors[] = 'La fin doit être après le début.';
            } elseif (substr($debut, 0, 10) !== substr($fin, 0, 10)) {
                $errors[] = 'Une intervention doit commencer et finir le même jour.';
            }
        }

        // 3. Les règles métier (seulement si tout ce qui précède est correct)
        if (!$errors) {
            $jour = substr($debut, 0, 10);
            $interventions = new InterventionModel($db);
            $idTracteur  = (int) $tracteur['id_tracteur'];
            $idChauffeur = (int) $chauffeur['id_chauffeur'];

            if ((new PanneModel($db))->enPanne($idTracteur, $jour)) {
                $errors[] = 'Ce tracteur est en panne le ' . $jour . '.';
            }

            $affTracteur = $interventions->affectationDuTracteur($idTracteur, $jour);
            if ($affTracteur !== null && (int) $affTracteur['id_chauffeur'] !== $idChauffeur) {
                $errors[] = 'Ce tracteur est déjà conduit par ' . $affTracteur['chauffeur'] . ' le ' . $jour
                          . ' : un chauffeur ne change pas de tracteur en cours de journée.';
            }

            $affChauffeur = $interventions->affectationDuChauffeur($idChauffeur, $jour);
            if ($affChauffeur !== null && (int) $affChauffeur['id_tracteur'] !== $idTracteur) {
                $errors[] = 'Ce chauffeur conduit déjà le tracteur ' . $affChauffeur['model_tracteur']
                          . ' le ' . $jour . '.';
            }

            if (!$errors && $interventions->chevauche($idTracteur, $jour, $debut, $fin)) {
                $errors[] = 'Ce tracteur a déjà une intervention qui chevauche cette période.';
            }
        }

        if ($errors) {
            $this->afficherFormulaire($errors, $old);
            return;
        }

        (new InterventionModel($db))->enregistrer(
            (int) $tracteur['id_tracteur'], (int) $chauffeur['id_chauffeur'], (int) $parcelle['id_parcelle'],
            $debut, $fin, (int) $old['recette'], (int) $old['gasoil']
        );
        Flight::redirect('/liste?date=' . substr($debut, 0, 10) . '&ok=1');
    }

    private function afficherFormulaire(array $errors, array $old): void
    {
        $db = Flight::db();
        Flight::render('intervention_form', [
            'tracteurs'  => (new TracteurModel($db))->findAll(),
            'chauffeurs' => (new ChauffeurModel($db))->findAll(),
            'parcelles'  => (new ParcelleModel($db))->findAll(),
            'errors'     => $errors,
            'old'        => $old,
        ]);
    }

    /** Transforme "2026-12-08T07:30" (champ datetime-local) en "2026-12-08 07:30", ou null si invalide. */
    private function lireDateHeure(string $texte): ?string
    {
        foreach (['Y-m-d\TH:i', 'Y-m-d\TH:i:s'] as $format) {
            $dt = \DateTime::createFromFormat($format, $texte);
            if ($dt !== false && $dt->format($format) === $texte) {
                return $dt->format('Y-m-d H:i');
            }
        }
        return null;
    }
}
