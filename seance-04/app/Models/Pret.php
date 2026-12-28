<?php

namespace App\Models;

use App\Core\Database;

class Pret
{
    public static function deEquipement(int $id): array
    {
        $stmt = Database::get()->prepare('SELECT * FROM prets WHERE equipement_id = :id ORDER BY date_sortie DESC, id DESC');
        $stmt->execute([':id' => $id]);
        return $stmt->fetchAll();
    }

    public static function valider(array $valeurs): array
    {
        $erreurs = [];

        if ($valeurs['emprunteur'] === '') {
            $erreurs[] = 'Nom obligatoire.';
        }
        if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = 'E-mail invalide.';
        }
        if ($valeurs['date_sortie'] === '' || $valeurs['date_retour'] === '') {
            $erreurs[] = 'Dates obligatoires.';
        } elseif ($valeurs['date_retour'] < $valeurs['date_sortie']) {
            $erreurs[] = 'Retour avant la sortie.';
        } elseif ((new \DateTime($valeurs['date_sortie']))->diff(new \DateTime($valeurs['date_retour']))->days > 14) {
            $erreurs[] = 'Un prêt ne peut pas dépasser 14 jours.';
        }
        if (!Equipement::estDisponible($valeurs['equipement'])) {
            $erreurs[] = 'Équipement non disponible.';
        }

        return $erreurs;
    }

    public static function enregistrer(array $valeurs): void
    {
        $pdo = Database::get();
        $pdo->beginTransaction();

        $stmt = $pdo->prepare('INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques) VALUES (:equipement, :emprunteur, :email, :date_sortie, :date_retour, :remarques)');
        $stmt->execute([
            ':equipement' => $valeurs['equipement'],
            ':emprunteur' => $valeurs['emprunteur'],
            ':email' => $valeurs['email'],
            ':date_sortie' => $valeurs['date_sortie'],
            ':date_retour' => $valeurs['date_retour'],
            ':remarques' => $valeurs['remarques']
        ]);

        $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = :id");
        $stmt->execute([':id' => $valeurs['equipement']]);

        $pdo->commit();
    }

    public static function rendre(int $id): bool
    {
        $pdo = Database::get();

        $stmt = $pdo->prepare('SELECT id FROM prets WHERE equipement_id = :id AND date_retour_effective IS NULL');
        $stmt->execute([':id' => $id]);
        $pret = $stmt->fetch();
        if (!$pret) {
            return false;
        }

        $pdo->beginTransaction();

        $stmt = $pdo->prepare("UPDATE prets SET date_retour_effective = date('now') WHERE id = :id");
        $stmt->execute([':id' => $pret['id']]);

        $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = :id");
        $stmt->execute([':id' => $id]);

        $pdo->commit();
        return true;
    }
}
