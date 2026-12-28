<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;

class AccueilController
{
    public static function index(): void
    {
        $etats = Equipement::decompte();
        Controller::vue('acceuil', ['etats' => $etats], 'Accueil');
    }
}
