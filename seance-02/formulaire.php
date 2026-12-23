<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$choix = (int) ($_POST['equipement'] ?? $_GET['equipement'] ?? 0);

$erreurs = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nom = ($_POST['emprunteur'] ?? '');
  $email = ($_POST['email'] ?? '');
  $sortie = $_POST['date_sortie'] ?? '';
  $retour = $_POST['date_retour'] ?? '';
  $remarque = $_POST['remarques'] ?? '';

  if ($nom === '') $erreurs[] = 'Nom obligatoire.';
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erreurs[] = 'E-mail invalide.';
  if ($sortie === '' || $retour === '') $erreurs[] = 'Dates obligatoires.';
  elseif ($retour < $sortie) $erreurs[] = 'Retour avant la sortie.';

  $req = $pdo->prepare("SELECT id FROM equipements WHERE id = ? AND etat = 'Disponible'");
  $req->execute([$choix]);
  if (!$req->fetch()) $erreurs[] = 'Équipement non disponible.';


  if (!$erreurs) {
    $pdo->beginTransaction();

    $req = $pdo->prepare('INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques) VALUES (?, ?, ?, ?, ?, ?)');
    $req->execute([$choix, $nom, $email, $sortie, $retour, $remarque]);

    $req = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?");
    $req->execute([$choix]);

    $pdo->commit();
    header('Location: liste.php');
  }
}
$disponible = $pdo->query('SELECT * FROM equipements WHERE etat = "Disponible"')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Équipements | Prêt de matériel</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>
  <header class="flex flex-col sm:flex-row items-center justify-between p-4 bg-gray-200">
    <h1>Prêt de matériel</h1>
    <nav class="flex items-center space-x-4">
      <a href="index.php">Accueil</a>
      <a href="liste.php">Équipements</a>
      <a href="formulaire.php">Nouveau prêt</a>
    </nav>
  </header>

  <main class="max-w-5xl mx-auto flex flex-col items-center p-4 sm:p-6 md:p-10 space-y-6 overflow-x-auto"">
    <h2 class=" text-2xl font-bold">Nouveau prêt</h2>
    <?php foreach ($erreurs as $erreur): ?>
      <p role="alert" class="text-red-600"><?= e($erreur) ?></p>
    <?php endforeach; ?>
    <form action="formulaire.php" method="post" class="w-full max-w-lg flex flex-col space-y-4">

      <label for="emprunteur">Nom de l'emprunteur</label>
      <input type="text" id="emprunteur" name="emprunteur" class="border rounded px-2 py-1" value="<?= e($_POST['emprunteur'] ?? '') ?>" required>

      <label for="email">E-mail</label>
      <input type="email" id="email" name="email" class="border rounded px-2 py-1" value="<?= e($_POST['email'] ?? '') ?>" required>

      <label for="equipement">Équipement</label>
      <select id="equipement" name="equipement" class="border rounded px-2 py-1">
        <?php foreach ($disponible as $dispo): ?>
          <option value="<?= (int) $dispo['id'] ?>" <?= $dispo['id'] == $choix ? 'selected' : '' ?>>
            <?= e($dispo['designation']) ?>
          </option>
        <?php endforeach; ?>
      </select>

      <label for="date_sortie">Date de sortie</label>
      <input type="date" id="date_sortie" name="date_sortie" class="border rounded px-2 py-1" value="<?= e($_POST['date_sortie'] ?? '') ?>" required>

      <label for="date_retour">Retour prévu</label>
      <input type="date" id="date_retour" name="date_retour" class="border rounded px-2 py-1" value="<?= e($_POST['date_retour'] ?? '') ?>" required>

      <label for="remarques">Remarques</label>
      <textarea id="remarques" name="remarques" rows="3" class="border rounded px-2 py-1"><?= e($_POST['remarques'] ?? '') ?></textarea>

      <button type="submit" class="border border-blue-600 text-blue-600 px-3 py-1 rounded">Enregistrer le prêt</button>
    </form>

  </main>

  <footer class="border-t mt-20 p-4">
    <p class="text-center text-sm text-gray-500">© 2026 ITUniversity</p>
  </footer>
</body>

</html>