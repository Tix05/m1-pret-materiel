<?php

namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class EquipementController
{
    public static function liste(): void
    {
        $recherche = trim((string) (Flight::request()->query->q ?? ''));
        $equipements = Equipement::tous();
        afficher('liste', ['equipements' => $equipements], 'Equipements');
    }

    public static function detail(string $id): void
    {
        $id = (int) $id;
        $equipement = Equipement::trouver($id);

        if (!$equipement) {
            erreur(404, "Équipement introuvable.");
        }

        $prets = Pret::deEquipement($id);
        afficher('detail', ['eq' => $equipement, 'prets' => $prets], 'Détail');
    }

    public static function api(): void
    {
        Flight::json(Equipement::tous());
    }

    public static function apiWithId(string $id): void
    {
        $equipement = Equipement::trouver((int) $id);

        if (!$equipement) {
            Flight::json(['erreur' => 'Équipement introuvable.'], 404);
            return;
        }

        Flight::json($equipement);
    }
}
