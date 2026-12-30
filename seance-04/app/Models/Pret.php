<?php
namespace App\Models;

use App\Core\Database;
use DateTime;

class Pret
{
  

    public static function findById(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM prets WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
    public static function isNotReturned(int $id) : array|false
    {
        $prets = Database::connexion()->prepare("SELECT * FROM prets WHERE id = ? and date_retour_effective IS NULL");
        $prets->execute([$id]);
        $pret = $prets->fetch();
        return $pret;
    }

    public static function valider (array $valeurs) :array
    {
        $erreurs = [];

        $emprunteur = $valeurs['emprunteur'] ?? '';
        $email = $valeurs['email'] ?? '';
        $equipement = $valeurs['equipement'] ?? '';
        $date_sortie = $valeurs['date_sortie'] ?? '';
        $date_retour = $valeurs['date_retour'] ?? '';

        if (empty($emprunteur)) {
            $erreurs[] = 'Le nom de l\'emprunteur est obligatoire.';
        }

        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = 'Une adresse e-mail valide est obligatoire.';
        }

        if (empty($date_sortie) || empty($date_retour)) {
            $erreurs[] = 'Les deux dates (sortie et retour prévu) sont obligatoires.';
        } elseif ($date_retour < $date_sortie) {
            $erreurs[] = 'La date de retour prévu ne peut pas être antérieure à la date de sortie.';
        } elseif ($date_sortie && $date_retour) {
            $date_sortie_obj = new DateTime($date_sortie);
            $date_retour_obj = new DateTime($date_retour);
            $interval = $date_sortie_obj->diff($date_retour_obj);
            if ($interval->days >14) {
                $erreurs[] = 'La durée du prêt ne peut pas dépasser 14 jours.';
            }
        }

        if (empty($equipement)) {
            $erreurs[] = 'Veuillez sélectionner un équipement.';
        } else {
            $check = Database::connexion()->prepare("SELECT id FROM equipements WHERE id = ? AND etat = 'Disponible'");
            $check->execute([$equipement]);
            
            if (!$check->fetch()) {
                $erreurs[] = 'L\'équipement sélectionné n\'est pas disponible.';
            }
        }
        return $erreurs;
    }

    public static function enregistrer($valeurs) : string {
        try {
            Database::connexion()->beginTransaction();
        
            $stmt = Database::connexion()->prepare(
                'INSERT INTO prets (emprunteur, email, equipement_id, date_sortie, date_retour_prevue, remarques) 
                VALUES (?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([$valeurs['emprunteur'], $valeurs['email'], $valeurs['equipement'], $valeurs['date_sortie'], $valeurs['date_retour'], $valeurs['remarques']]);

            Database::connexion()->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?")->execute([$valeurs['equipement']]);

            Database::connexion()->commit();

            return 'Prêt enregistré avec succès !';

        } catch (PDOException $e) {
            Database::connexion()->rollBack();
            return 'Une erreur s\'est produite lors de la transaction :' . $e->getMessage();
        }
    }    

    public static function validerRetour(array $valeurs): array{
        
        $erreurs = [];
        $date_retour_effective = $valeurs['date_retour_effective'] ?? '';
        $pretId = $valeurs['id'] ?? '';
        $pret = self::findById((int)$pretId);

        if (empty($date_retour_effective)) {
            $erreurs[] = 'La date de retour effectif est obligatoire.';
        } elseif (
            $date_retour_effective < $pret['date_sortie']) {
            $erreurs[] = 'La date de retour effectif ne peut pas être antérieure à la date de sortie.';
        }

        return $erreurs;
    }

     public static function rendre($valeurs): string {

        try {
            Database::connexion()->beginTransaction();
            
            $stmt =Database::connexion()->prepare("UPDATE prets SET date_retour_effective = ? WHERE id = ? AND date_retour_effective IS NULL");
            $stmt->execute([$valeurs['date_retour_effective'], $valeurs['id']]);

            Database::connexion()->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ?")->execute([$valeurs['equipement']]);

            Database::connexion()->commit();
            $message = 'Retour de prêt enregistré avec succès !';
            return $message;
        } catch (PDOException $e) {
            Database::connexion()->rollBack();
            $erreurs[] = 'Une erreur s\'est produite lors de la transaction.';
            return 'Une erreur s\'est produite lors de la transaction :' . $e->getMessage();
        }
        
    }

    public static function enRetard(): array
    {
        $stmt = Database::connexion()->query("SELECT * FROM prets join equipements ON prets.equipement_id = equipements.id WHERE date_retour_effective IS NULL AND date_retour_prevue < DATE('now')");
        return $stmt->fetchAll();
    }

}
