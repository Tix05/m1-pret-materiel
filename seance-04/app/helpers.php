<?php
// Échappe un texte avant affichage dans une page HTML
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function classe_etat(string $etat): string
{
    $couleurs = [
        'Disponible' => 'bg-green-100 text-green-800',
        'Prêté'   => 'bg-orange-100 text-orange-800',
        'En panne'   => 'bg-red-100 text-red-800',
    ];
    return $couleurs[$etat];
}

function url(string $chemin): string
{
    return $chemin === '/' ? '/' : '/' . trim($chemin, '/');
}

function vue(string $gabarit, array $donnees, string $titre): void
{
    extract($donnees);
    ob_start();
    require __DIR__ . '/../templates/' . $gabarit . '.php';
    $contenu = ob_get_clean();
    require __DIR__ . '/../templates/layout.php';
}

function rediriger(string $chemin): void
{
    header('Location: ' . url($chemin));
    exit;
}

function erreur(int $code, string $message): void
{
    http_response_code($code);
    vue('erreur', ['code' => $code, 'message' => $message], 'Erreur ' . $code);
    exit;
}

function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : trim($chemin, '/');
}
