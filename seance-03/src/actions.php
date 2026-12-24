<?php
function action_accueil()
{
    $pdo = connecter();
    $etats = $pdo->query('SELECT etat, COUNT(*) AS nombre FROM equipements GROUP BY etat')->fetchAll();
    vue('acceuil', ['etats' => $etats], 'Accueil');
}

function action_liste()
{
    $pdo = connecter();
    $equipements = $pdo->query('SELECT * FROM equipements')->fetchAll();
    vue('liste', ['equipements' => $equipements], 'Equipements');
}

function action_detail($id)
{
    $pdo = connecter();

    $req = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
    $req->execute([$id]);
    $eq = $req->fetch();

    if (!$eq) {
        erreur(404, 'Équipement introuvable.');
    }

    $req = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC');
    $req->execute([$id]);
    $prets = $req->fetchAll();

    vue('detail', ['eq' => $eq, 'prets' => $prets], 'Détail');
}

function action_formulaire()
{
    $pdo = connecter();
    $choix = (int) ($_POST['equipement'] ?? $_GET['equipement'] ?? 0);
    $disponible = $pdo->query('SELECT * FROM equipements WHERE etat = "Disponible"')->fetchAll();

    vue('formulaire', [
        'erreurs' => [],
        'choix' => $choix,
        'disponible' => $disponible,
        'valeurs' => [],
    ], 'Formulaire');
}

function action_enregistrer()
{
  $pdo = connecter();
  $choix = (int) ($_POST['equipement'] ?? $_GET['equipement'] ?? 0);

  $erreurs = [];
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
    $_SESSION['confirme'] = 'Prêt enregistré.';
    rediriger('/equipements/' . $choix);
  }

  $disponible = $pdo->query('SELECT * FROM equipements WHERE etat = "Disponible"')->fetchAll();
  vue('formulaire', [
    'erreurs' => $erreurs,
    'choix' => $choix,
    'disponible' => $disponible,
    'valeurs' => [
      'emprunteur' => $nom,
      'email' => $email,
      'date_sortie' => $sortie,
      'date_retour' => $retour,
      'remarques' => $remarque,
    ],
  ], 'Formulaire');
}

function action_retour($id)
{
    $pdo = connecter();

    $req = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
    $req->execute([$id]);
    $eq = $req->fetch();
    if (!$eq) {
        erreur(404, 'Équipement introuvable.');
    }

    $req = $pdo->prepare('SELECT id FROM prets WHERE equipement_id = ? AND date_retour_effective IS NULL');
    $req->execute([$id]);
    $pret = $req->fetch();
    if (!$pret) {
        erreur(404, 'Prêt introuvable.');
    }

    $pdo->beginTransaction();

    $req = $pdo->prepare("UPDATE prets SET date_retour_effective = date('now') WHERE id = ?");
    $req->execute([$pret['id']]);

    $req = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ?");
    $req->execute([$id]);

    $pdo->commit();
    $_SESSION['confirmation'] = 'Retour enregistré.';
    rediriger('/equipements/' . $id);
}
