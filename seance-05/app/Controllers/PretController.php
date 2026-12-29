<?php

namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class PretController
{
    public static function formulaire(): void
    {
        vue('formulaire', [
            'erreurs' => [],
            'choix' => (int) Flight::get('equipement'),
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
            rediriger('/equipements/' . $valeurs['equipement']);
        }

        vue('formulaire', [
            'erreurs' => $erreurs,
            'choix' => $valeurs['equipement'],
            'disponible' => Equipement::disponibles(),
            'valeurs' => $valeurs,
        ], 'Formulaire');
    }

    public static function retour(int $id): void
    {
        if (!Equipement::trouver($id)) {
            erreur(404, 'Équipement introuvable.');
        }

        if (!Pret::rendre($id)) {
            erreur(404, 'Prêt introuvable.');
        }

        $_SESSION['confirme'] = 'Retour enregistré.';
        rediriger('/equipements/' . $id);
    }
}
