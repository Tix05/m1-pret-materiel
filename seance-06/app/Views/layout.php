<?php $page = chemin_courant(); ?>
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
            <a href="<?= url('/') ?>" class="<?= $page === '/' ? 'underline' : '' ?>">Accueil</a>
            <a href="<?= url('/equipements') ?>" class="<?= str_starts_with($page, 'equipements') ? 'underline' : '' ?>">Équipements</a>
            <a href="<?= url('/prets/nouveau') ?>" class="<?= str_starts_with($page, 'prets') ? 'underline' : '' ?>">Nouveau prêt</a>
        </nav>
    </header>

    <?php if (isset($_SESSION['confirme'])): ?>
        <p role="status" class="mx-4 mt-4 rounded bg-green-100 p-3 text-green-800 w-fit"><?= e($_SESSION['confirme']) ?></p>
        <?php unset($_SESSION['confirme']); ?>
    <?php endif; ?>

    <?= $contenu ?>

    <footer class="border-t mt-20 p-4">
        <p class="text-center text-sm text-gray-500">© 2026 ITUniversity</p>
    </footer>
    <script>
        const bouton = document.getElementById("theme-toggle");

        if (localStorage.getItem("theme") === "dark") {
            document.documentElement.classList.add("dark");
        }

        function actualiserBouton() {
            const sombre = document.documentElement.classList.contains("dark");
            bouton.textContent = sombre ? "Mode clair" : "Mode sombre";
        }

        actualiserBouton();

        bouton.addEventListener("click", function() {
            const sombre = document.documentElement.classList.toggle("dark");
            localStorage.setItem("theme", sombre ? "dark" : "light");
            actualiserBouton();
        });
    </script>
</body>