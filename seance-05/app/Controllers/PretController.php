<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;
use App\Core\Request;

class PretController
{
    public static function formulaire(): void
    {
        Controller::vue('formulaire', [
            'erreurs' => [],
            'choix' => (int) Request::get('equipement'),
            'disponible' => Equipement::disponibles(),
            'valeurs' => [],
        ], 'Formulaire');
    }

    public static function enregistrer(): void
    {
        $valeurs = [
            'equipement' => (int) Request::post('equipement'),
            'emprunteur' => Request::post('emprunteur'),
            'email' => Request::post('email'),
            'date_sortie' => Request::post('date_sortie'),
            'date_retour' => Request::post('date_retour'),
            'remarques' => Request::post('remarques'),
        ];

        $erreurs = Pret::valider($valeurs);

        if (!$erreurs) {
            Pret::enregistrer($valeurs);
            $_SESSION['confirme'] = 'Prêt enregistré.';
            Controller::rediriger('/equipements/' . $valeurs['equipement']);
        }

        Controller::vue('formulaire', [
            'erreurs' => $erreurs,
            'choix' => $valeurs['equipement'],
            'disponible' => Equipement::disponibles(),
            'valeurs' => $valeurs,
        ], 'Formulaire');
    }

    public static function retour(int $id): void
    {
        if (!Equipement::trouver($id)) {
            Controller::erreur(404, 'Équipement introuvable.');
        }

        if (!Pret::rendre($id)) {
            Controller::erreur(404, 'Prêt introuvable.');
        }

        $_SESSION['confirme'] = 'Retour enregistré.';
        Controller::rediriger('/equipements/' . $id);
    }
}
