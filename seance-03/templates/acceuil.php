<main class="max-w-5xl mx-auto p-6 space-y-6">
    <h2 class="text-2xl font-bold">Tableau de bord</h2>
    <?php foreach ($etats as $ligne): ?>
        <p><?= e($ligne['etat']) ?> : <span><?= (int) $ligne['nombre'] ?></span></p>
    <?php endforeach; ?>
</main>
