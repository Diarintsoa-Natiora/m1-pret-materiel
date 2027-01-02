<?php
namespace App\Controllers;
use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class PretController extends Controller {


    public function action_formulaire()
    {
        $message = '';
        $erreurs = [];
        $equipements = Equipement::disponibles();
        $equipementSelectionne = $this->request->get('equipement') ?? '';
        $this->vue('formulaire', ['titre' => 'Nouveau prêt','equipements' => $equipements,'equipementSelectionne' => $equipementSelectionne, 'message' => $message, 'erreurs' => $erreurs], 'Nouveau prêt');
    }

    public function enregistrer()
    {
        $message ='';
        $erreurs = [];

        $valeurs = [
            'emprunteur' => trim($this->request->post('emprunteur') ?? ''),
            'email' => trim($this->request->post('email') ?? ''),
            'equipement' => $this->request->post('equipement') ?? '',
            'date_sortie' => $this->request->post('date_sortie') ?? '',
            'date_retour' => $this->request->post('date_retour') ?? '',
            'remarques' => trim($this->request->post('remarques') ?? '')
        ];
        
        $erreurs = Pret::valider($valeurs);

        $equipementSelectionne = $valeurs['equipement'] ?? '';

         if (empty($erreurs)) {
            try{
                $message = Pret::enregistrer($valeurs);
                definir_flash($message);
                $this->rediriger('/equipements/' . urlencode($equipement));
                exit;

            }catch(\PDOException $e){
                $erreurs[] = $e->getMessage();
                this->erreur(500, ['Une erreur s\'est produite lors de l\'enregistrement du prêt.']);
            }
         } else {
            $equipements = Equipement::disponibles();
            $this->vue('formulaire', ['titre' => 'Nouveau prêt','equipements' => $equipements,'message' => $message, 'erreurs' => $erreurs, 'equipementSelectionne' => $equipementSelectionne], 'Nouveau prêt');
         }
    }

    public function action_retour(int $pretId) {
        $message ='';
        $erreurs = [];
    
        $id = $pretId;
        $pret = Pret::findById($id);

        if (!$pret) {
            $this->erreur(404, ['Prêt introuvable.']);
            exit;
        }
        
        $this->vue('retour', ['titre' => 'Retour d\'un prêt','pret' => $pret,'message' => $message, 'erreurs' => $erreurs], 'Retour d\'un prêt');
    }

    public function action_retour_formulaire(){
        $message ='';
        $erreurs = [];

        $valeurs = [
            'id' => $this->request->post('id') ?? '',
            'date_retour_effective' => $this->request->post('date_retour_effective') ?? '',
            'equipement' => $this->request->post('equipement') ?? ''
        ];
        
        $pret = Pret::isNotReturned($valeurs['id']);
        
        if(!$pret) {
           $this->erreur(404, ['Prêt introuvable ou déjà retourné.']);
            exit;
        }

        $erreurs = Pret::validerRetour($valeurs);

        if(empty($erreurs)) {
            try {
                $message = Pret::rendre($valeurs);
                definir_flash($message);
                $this->rediriger('/equipements/' . urlencode($valeurs['equipement']));
                exit;
            } catch (\PDOException $e) {
                $erreurs[] = 'Une erreur s\'est produite lors de la transaction.';
                $this->erreur(500, ['Une erreur s\'est produite lors de la transaction.']);
            }
        } else {
            $this->vue('retour', ['titre' => 'Retour d\'un prêt','pret' => $pret,'message' => $message, 'erreurs' => $erreurs], 'Retour d\'un prêt');
        }
    }

    public function enRetard(){
        $Prets = Pret::enRetard();
       
        $this->vue('retard', ['titre' => 'Prets en retard','Prets' => $Prets], 'Prets en retard');
    }

}