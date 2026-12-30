<?php

namespace App\Controllers;
use App\Core\Controller;
use App\Models\Equipement;

class EquipementController extends Controller {

    

    public function liste() {
        $q = $this->request->get('q');
        $equipements = Equipement::tous($q);
        $message = $this->request->get('message');
        $this->vue('liste', ['equipements' => $equipements, 'message' => $message, 'search' => $q], 'Liste des équipements');
    }

    public function detail(int $id) {

        if (!isset($id)) {
            $this->erreur(400, ['Équipement non spécifié.']);
        }

        $equipementId = $id;
        $equipement = Equipement::trouver($equipementId);

        if (!$equipement) {
            $this->erreur(404, ['Équipement introuvable.']);
            exit;
        }

        $historique = Equipement::historique($equipementId);

        $this->vue('detail', ['equipement' => $equipement, 'historique' => $historique], 'Détail de l\'équipement');
    }
}