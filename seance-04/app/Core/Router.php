<?php

namespace App\Core;

class Router
{
    public static function repartir(string $methode, string $chemin, array $routes): void
    {
        $chemin_connu = false;

        foreach ($routes as [$methode_route, $motif, $action]) {
            if (preg_match($motif, $chemin, $trouve) !== 1) {
                continue;
            }
            $chemin_connu = true;

            if ($methode_route !== $methode) {
                continue;
            }

            array_shift($trouve);
            $action(...array_map('e', $trouve));
            return;
        }

        if ($chemin_connu) {
            Controller::erreur(405, 'Méthode non autorisée pour cette adresse.');
        }
        Controller::erreur(404, 'Page introuvable.');
    }
}
