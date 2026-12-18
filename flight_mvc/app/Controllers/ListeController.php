<?php
namespace App\Controllers;

use App\Models\InterventionModel;
use Flight;

/** Page 2 : liste par jour (demande 1) avec filtre sur la date. */
class ListeController
{
    public function index(): void
    {
        $date  = trim((string) Flight::request()->query->date);
        $error = null;

        if ($date !== '') {
            $dt = \DateTime::createFromFormat('Y-m-d', $date);
            if ($dt === false || $dt->format('Y-m-d') !== $date) {
                $error = 'Date invalide.';
                $date = '';
            }
        }

        $lignes = (new InterventionModel(Flight::db()))->listeParJour($date !== '' ? $date : null);

        Flight::render('liste', [
            'lignes' => $lignes,
            'date'   => $date,
            'error'  => $error,
            'ok'     => (string) Flight::request()->query->ok === '1',
        ]);
    }
}
