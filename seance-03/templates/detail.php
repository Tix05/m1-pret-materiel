<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$req = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
$req->execute([$id]);
$eq = $req->fetch();

$req = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC');
$req->execute([$id]);
$prets = $req->fetchAll();

if (!$eq) {
    http_response_code(404);
    echo 'Équipement introuvable.';
    exit;
}
?>
<?php
$titre = 'Détail';
include __DIR__ . '/inc/header.php';
?>

<main class="max-w-5xl mx-auto p-6 flex flex-col space-y-6">
    <a href="liste.php">← Retour à la liste</a>
    <section class="border rounded-lg p-6">
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-xl font-bold"><?= e($eq['reference']) ?> · <?= e($eq['designation']) ?></h2>
            <span><?= e($eq['etat']) ?></span>
        </div>
        <p class="text-gray-600 mb-4">Salle B12 · acheté en 2023</p>
        <?php if ($eq['etat'] === 'Disponible'): ?>
            <a href="formulaire.php?equipement=<?= (int) $eq['id'] ?>" class="border border-blue-600 text-blue-600 px-3 py-1 rounded">Emprunter</a>
        <?php endif; ?>
    </section>

    <section>
        <h2 class="text-xl font-bold mb-4">Historique des prêts</h2>

        <ul class="space-y-3 text-gray-700">
            <?php foreach ($prets as $pret): ?>
                <li>
                    <?= e($pret['emprunteur']) ?> · <?= e($pret['date_sortie']) ?> → <?= e($pret['date_retour_prevue']) ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>
</main>

<?php include __DIR__ . '/inc/footer.php'; ?>

</html>