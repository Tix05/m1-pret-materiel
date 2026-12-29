<?php

namespace App\Core;

class Controller
{
    public static function vue(string $nom, array $donnees, string $titre): void
    {
        extract($donnees);
        ob_start();
        require __DIR__ . "/../Views/$nom.php";
        $contenu = ob_get_clean();
        require __DIR__ . '/../Views/layout.php';
    }

    public static function rediriger(string $chemin): void
    {
        header('Location: ' . url($chemin));
        exit;
    }

    public static function erreur(int $code, string $message): void
    {
        http_response_code($code);
        self::vue('erreur', ['code' => $code, 'message' => $message], 'Erreur ' . $code);
        exit;
    }

    public static function json(array $json_data): void
    {
        header('Content-Type: application/json');
        echo json_encode($json_data);
    }
}
