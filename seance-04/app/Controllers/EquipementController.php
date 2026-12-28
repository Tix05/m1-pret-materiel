<?php

namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use App\Core\Controller;

class EquipementController
{
    public static function liste(): void
    {
        $equipements = Equipement::tous();
        Controller::vue('liste', ['equipements' => $equipements], 'Equipements');
    }

    public static function detail(int $id): void
    {
        $equipement = Equipement::trouver($id);

        if (!$equipement) {
            Controller::erreur(404, "Équipement introuvable.");
        }

        $prets = Pret::deEquipement($id);
        Controller::vue('detail', ['eq' => $equipement, 'prets' => $prets], 'Détail');
    }

    public static function api(): void
    {
        Controller::json(Equipement::tous());
    }
}
