<?php
define('DB_FILE', sys_get_temp_dir() . '/test_modeles.sqlite');
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../vendor/autoload.php';

use App\Core\Database;
use App\Models\Equipement;
use App\Models\Pret;

Database::get()->exec(file_get_contents(__DIR__ . '/../schema.sql'));

$echecs = 0;

function verifier(bool $condition, string $message): void
{
    global $echecs;

    if ($condition) {
        echo "OK     $message\n";
    } else {
        echo "ÉCHEC  $message\n";
        $echecs++;
    }
}

$pret = [
    'equipement' => 1,
    'emprunteur' => 'Rakoto',
    'email' => 'rakoto@example.com',
    'date_sortie' => '2026-12-28',
    'date_retour' => '2026-12-30',
    'remarques' => '',
];

$emailInvalide = $pret;
$emailInvalide['email'] = 'abc';

$dejaPrete = $pret;
$dejaPrete['equipement'] = 2;

verifier(count(Equipement::tous()) === 4, 'tous() renvoie 4 équipements');
verifier(Equipement::trouver(1) !== false, 'trouver(1) trouve un équipement');
verifier(Equipement::trouver(999) === false, 'trouver(999) ne trouve rien');
verifier(count(Equipement::disponibles()) === 2, 'disponibles() renvoie 2 équipements');
verifier(Pret::valider($pret) === [], 'valider() accepte un prêt correct');
verifier(Pret::valider($emailInvalide) !== [], 'valider() refuse un e-mail invalide');
verifier(Pret::valider($dejaPrete) !== [], 'valider() refuse un équipement déjà prêté');

Pret::enregistrer($pret);
verifier(Equipement::trouver(1)['etat'] === 'Prêté', 'enregistrer() passe l\'équipement à Prêté');

Pret::rendre(1);
verifier(Equipement::trouver(1)['etat'] === 'Disponible', 'rendre() remet l\'équipement à Disponible');

unlink(DB_FILE);

if ($echecs > 0) {
    echo "\n$echecs échec(s)\n";
    exit(1);
}
echo "\nTous les tests passent\n";
