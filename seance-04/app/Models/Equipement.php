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
        $stmt = Database::get()->query("SELECT * FROM equipements WHERE etat = 'Disponible'");
        return $stmt->fetchAll();
    }

    public static function estDisponible(int $id): bool
    {
        $stmt = Database::get()->prepare('SELECT etat FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $result = $stmt->fetch();
        return $result && $result['etat'] === 'Disponible';
    }

    public static function decompte(): array
    {
        $stmt = Database::get()->query('SELECT etat, COUNT(*) AS nombre FROM equipements GROUP BY etat');
        return $stmt->fetchAll();
    }
}
