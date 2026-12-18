<?php
namespace App\Controllers;

use App\Models\SalaireModel;
use Flight;

/** Page 3 : salaire journalier des chauffeurs et modification des pourcentages. */
class SalaireController
{
    public function index(): void
    {
        $this->afficher([]);
    }

    public function changerTaux(): void
    {
        $data  = Flight::request()->data;
        $model = new SalaireModel(Flight::db());
        $errors = [];

        $bas   = str_replace(',', '.', trim((string) $data->taux_bas));
        $haut  = str_replace(',', '.', trim((string) $data->taux_haut));
        $effet = trim((string) $data->date_effet);

        if (!is_numeric($bas) || $bas < 0 || $bas > 100)   { $errors[] = 'Le taux bas doit être un nombre entre 0 et 100.'; }
        if (!is_numeric($haut) || $haut < 0 || $haut > 100) { $errors[] = 'Le taux haut doit être un nombre entre 0 et 100.'; }

        $dt = \DateTime::createFromFormat('Y-m-d', $effet);
        if ($dt === false || $dt->format('Y-m-d') !== $effet) {
            $errors[] = 'La date d\'effet est invalide.';
        } else {
            $actuel = $model->tauxActuel();
            if ($actuel !== null && $effet <= $actuel['date_debut']) {
                $errors[] = 'La date d\'effet doit être après le ' . $actuel['date_debut']
                          . ' (début du taux actuel).';
            }
        }

        if ($errors) {
            $this->afficher($errors);
            return;
        }

        $model->changerTaux((float) $bas, (float) $haut, $effet);
        Flight::redirect('/salaires?ok=1');
    }

    private function afficher(array $errors): void
    {
        $model = new SalaireModel(Flight::db());
        Flight::render('salaires', [
            'salaires'   => $model->salairesParJour(),
            'historique' => $model->historiqueTaux(),
            'actuel'     => $model->tauxActuel(),
            'errors'     => $errors,
            'ok'         => (string) Flight::request()->query->ok === '1',
        ]);
    }
}
