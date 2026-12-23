<main class="max-w-5xl mx-auto flex flex-col items-center p-4 sm:p-6 md:p-10 space-y-6 overflow-x-auto"">
    <h2 class=" text-2xl font-bold">Nouveau prêt</h2>
  <?php foreach ($erreurs as $erreur): ?>
    <p role="alert" class="text-red-600"><?= e($erreur) ?></p>
  <?php endforeach; ?>
  <form action="<?= url('/prets/nouveau') ?>" method="post" class="w-full max-w-lg flex flex-col space-y-4">

    <label for="emprunteur">Nom de l'emprunteur</label>
    <input type="text" id="emprunteur" name="emprunteur" class="border rounded px-2 py-1" value="<?= e($valeurs['emprunteur'] ?? '') ?>" required>

    <label for="email">E-mail</label>
    <input type="email" id="email" name="email" class="border rounded px-2 py-1" value="<?= e($valeurs['email'] ?? '') ?>" required>

    <label for="equipement">Équipement</label>
    <select id="equipement" name="equipement" class="border rounded px-2 py-1">
      <?php foreach ($disponible as $dispo): ?>
        <option value="<?= (int) $dispo['id'] ?>" <?= $dispo['id'] == $choix ? 'selected' : '' ?>>
          <?= e($dispo['designation']) ?>
        </option>
      <?php endforeach; ?>
    </select>

    <label for="date_sortie">Date de sortie</label>
    <input type="date" id="date_sortie" name="date_sortie" class="border rounded px-2 py-1" value="<?= e($valeurs['date_sortie'] ?? '') ?>" required>

    <label for="date_retour">Retour prévu</label>
    <input type="date" id="date_retour" name="date_retour" class="border rounded px-2 py-1" value="<?= e($valeurs['date_retour'] ?? '') ?>" required>

    <label for="remarques">Remarques</label>
    <textarea id="remarques" name="remarques" rows="3" class="border rounded px-2 py-1"><?= e($valeurs['remarques'] ?? '') ?></textarea>

    <button type="submit" class="border border-blue-600 text-blue-600 px-3 py-1 rounded">Enregistrer le prêt</button>
  </form>

</main>
