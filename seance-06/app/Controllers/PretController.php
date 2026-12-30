<?php

namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class PretController
{
    public static function formulaire(): void
    {
        afficher('formulaire', [
            'erreurs' => [],
            'choix' => (int) (Flight::request()->query->equipement ?? 0),
            'disponible' => Equipement::disponibles(),
            'valeurs' => [],
        ], 'Formulaire');
    }

    public static function enregistrer(): void
    {
        $valeurs = [
            'equipement' => (int) Flight::post('equipement', 0),
            'emprunteur' => Flight::post('emprunteur', ''),
            'email' => Flight::post('email', ''),
            'date_sortie' => Flight::post('date_sortie', ''),
            'date_retour' => Flight::post('date_retour', ''),
            'remarques' => Flight::post('remarques', ''),
        ];

        $erreurs = Pret::valider($valeurs);

        if (!$erreurs) {
            Pret::enregistrer($valeurs);
            $_SESSION['confirme'] = 'Prêt enregistré.';
            Flight::redirect('/equipements/' . $valeurs['equipement']);
            return;
        }

        afficher('formulaire', [
            'erreurs' => $erreurs,
            'choix' => $valeurs['equipement'],
            'disponible' => Equipement::disponibles(),
            'valeurs' => $valeurs,
        ], 'Formulaire');
    }

    public static function retour(string $id): void
    {
        $id = (int) $id;
        if (!Equipement::trouver($id)) {
            erreur(404, 'Équipement introuvable.');
        }

        if (!Pret::rendre($id)) {
            erreur(404, 'Prêt introuvable.');
        }

        $_SESSION['confirme'] = 'Retour enregistré.';
        Flight::redirect('/equipements/' . $id);
        return;
    }
}
