<?php
require __DIR__ . '/../app/autoload.php';

use App\Core\Database;
use App\Models\Equipement;
use App\Models\Pret;

const DB_FILE = __DIR__ . '/../data/pret_temps.sqlite';


if (!is_dir(dirname(DB_FILE))) {
    mkdir(dirname(DB_FILE), 0777, true);
}

$pdo = Database::connexion();

$pdo->exec(file_get_contents(__DIR__ . '/../schema.sql'));

$echecs = 0;

function verifier(bool $condition, string $message)
{
    if($condition) {
        echo "OK : $message\n";
    } else {
        echo "ECHEC : $message\n";
        $echecs++;
    }
}

$tous = Equipement::tous();
verifier(count($tous) > 0, 'Equipement::tous() sans recherche retourne des résultats');

$tousAvecRecherche = Equipement::tous('ordinateur');
verifier(count($tousAvecRecherche) > 0, 'Equipement::tous() avec recherche retourne des résultats');

$trouverExistant = Equipement::trouver(1);
verifier($trouverExistant !== false, 'Equipement::trouver() retourne un résultat pour un ID existant'); 

$trouverNonExistant = Equipement::trouver(9999);
verifier($trouverNonExistant === false, 'Equipement::trouver() retourne false pour un ID non existant');

$disponibles = Equipement::disponibles();
verifier(count($disponibles) > 0, 'Equipement::disponibles() retourne des résultats');
$valider = Pret::valider([
    'emprunteur' => 'John Doe',
    'email' => 'john.doe@example.com',
    'equipement' => 1,
    'date_sortie' => '2024-06-01',
    'date_retour' => '2024-06-10'
]);
verifier(empty($valider), 'Pret::valider() retourne un tableau vide pour des données valides');

$invalide = Pret::valider([
    'emprunteur' => '',
    'email' => 'invalid-email',
    'equipement' => 2,
    'date_sortie' => '2024-06-10',
    'date_retour' => '2024-06-01'
]);
verifier(!empty($invalide), 'Pret::valider() retourne des erreurs pour des données invalides');

$enregistrer = Pret::enregistrer([
    'emprunteur' => 'Jane Doe',
    'email' => 'jane.doe@example.com',
    'equipement' => 1,
    'date_sortie' => '2024-06-01',
    'date_retour' => '2024-06-10',
    'remarques' => 'Test de prêt'
]);
verifier(strpos($enregistrer, 'Prêt enregistré avec succès') !== false, 'Pret::enregistrer() retourne un message de succès après l\'enregistrement');

$retour = Pret::rendre([
    'id' => 1,
    'equipement' => 1,
    'date_retour_effective' => '2024-06-18'
]);
verifier(strpos($retour, 'Retour de prêt enregistré avec succès') !== false, 'Pret::retourner() retourne un message de succès après le retour');

$pdo = null;

Database::fermer();

if (is_file(DB_FILE)) {
    unlink(DB_FILE);
}

if ($echecs > 0) {
    echo "\nRésultat : $echecs test(s) en échec.\n";
    exit(1);
}

echo "\nTous les tests sont passés avec succès !\n";
exit(0);
