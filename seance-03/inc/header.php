<?php $page = basename($_SERVER['PHP_SELF']);
$titre = $titre ?? '' ?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre) ?> | Prêt de matériel</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style type="text/tailwindcss">
        @custom-variant dark (&:where(.dark, .dark *));
    </style>
</head>

<body>
    <header class="flex flex-col sm:flex-row items-center justify-between p-4 bg-gray-200 dark:bg-gray-800 dark:text-white">
        <h1>Prêt de matériel</h1>
        <button id="theme-toggle" type="button">Mode sombre</button>
        <nav class="flex items-center space-x-4">
            <a href="index.php" class="<?= $page === 'index.php' ? 'underline' : '' ?>">Accueil</a>
            <a href="liste.php" class="<?= $page === 'liste.php' ? 'underline' : '' ?>">Équipements</a>
            <a href="formulaire.php" class="<?= $page === 'formulaire.php' ? 'underline' : '' ?>">Nouveau prêt</a>
        </nav>
    </header>