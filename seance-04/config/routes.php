<?php
use App\Controllers\AccueilController;
use App\Controllers\EquipementController;
use App\Controllers\PretController;

return [
    ['GET',  '#^/$#',                       [AccueilController::class, 'index'] ],
    ['GET',  '#^/equipements$#',            [EquipementController::class, 'liste'] ],
    ['GET',  '#^/equipements/([0-9]+)$#',   [EquipementController::class, 'detail'] ],
    ['GET',  '#^/prets/nouveau$#',          [PretController::class, 'action_formulaire'] ],
    ['POST', '#^/prets/nouveau$#',          [PretController::class, 'enregistrer'] ],
    ['GET', '#^/prets/([0-9]+)/retour$#',   [PretController::class, 'action_retour'] ],
    ['POST', '#^/prets/([0-9]+)/retour$#',  [PretController::class, 'action_retour_formulaire'] ],
    ['GET', '#^/prets/retard$#',            [PretController::class, 'enRetard'] ],
];
