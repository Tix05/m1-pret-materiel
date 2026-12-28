<?php

namespace App\Models;

use App\Core\Database;

class Equipement
{
    public static function trouver(int $id): array|false
    {
        $stmt = Database::get()->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public static function tous(): array
    {
        $stmt = Database::get()->query('SELECT * FROM equipements');
        return $stmt->fetchAll();
    }

    public static function disponibles(): array
    {
        $stmt = Database::get()->query('SELECT * FROM equipements WHERE disponible = 1');
        return $stmt->fetchAll();
    }

    public static function estDisponible(int $id): bool
    {
        $stmt = Database::get()->prepare('SELECT disponible FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $result = $stmt->fetch();
        return $result && $result['disponible'] == 1;
    }

    public static function decompte(): array
    {
        $stmt = Database::get()->query('SELECT disponible, COUNT(*) AS nombre FROM equipements GROUP BY disponible');

        $resultats = $stmt->fetchAll();

        $decompte = [
            0 => 0,
            1 => 0
        ];

        foreach ($resultats as $resultat) {
            $decompte[(int)$resultat['disponible']] = (int)$resultat['nombre'];
        }

        return $decompte;
    }
}
