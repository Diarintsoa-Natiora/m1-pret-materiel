<?php
require __DIR__ . '/../config/config.php';
require __DIR__ . '/autoload.php';

use App\Models\Equipement;

$resultat = Equipements::tous();

print_r($resultat);
