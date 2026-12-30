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

function chemin_courant(): string
{
    $chemin = parse_url(Flight::request()->url, PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : trim($chemin, '/');
}

function afficher(string $gabarit, array $donnees, string $titre): void
{
    Flight::render($gabarit, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $titre]);
}

function erreur(int $code, string $message): void
{
    http_response_code($code);
    afficher('erreur', ['code' => $code, 'message' => $message], 'Erreur ' . $code);
    exit;
}
