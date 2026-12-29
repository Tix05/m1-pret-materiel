<?php

namespace App\Controllers;

use App\Models\Equipement;

class AccueilController
{
    public static function index(): void
    {
        $etats = Equipement::decompte();
        afficher('acceuil', ['etats' => $etats], 'Accueil');
    }
}
