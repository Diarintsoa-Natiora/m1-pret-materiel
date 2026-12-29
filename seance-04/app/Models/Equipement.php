<?php
namespace App\Models;

use App\Core\Database;

class Equipement
{
     

    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public static function tous(string $q = null): array
    {
        $equipements = []; 

        if($q !== '') {
            $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');
            $stmt->execute(["%$q%"]);
            $equipements = $stmt->fetchAll();
        } else {
            $stmt = Database::connexion()->query('SELECT * FROM equipements  ORDER BY reference');
            $equipements = $stmt->fetchAll();
        }

        return $equipements;
    }

    public static function disponibles(): array
    {
        $equipements = []; 

        $stmt = Database::connexion()->query("SELECT * FROM equipements  where etat = 'Disponible' ORDER BY reference");
        $equipements = $stmt->fetchAll();

        return $equipements;
    }

    public static function estDisponible(int $id): bool
    {
        $stmt = Database::connexion()->prepare('SELECT etat FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $etat = $stmt->fetchColumn();
        return $etat === 'Disponible';
    }

    public static function decompte(): array
    {
        $stmt = Database::connexion()->query('SELECT etat, COUNT(id) as total FROM equipements GROUP BY etat');
        return $stmt->fetchAll();
    }
    public static function historique(int $equipementId): array
    {
        $historique = Database::connexion()->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC');
        $historique->execute([$equipementId]);
        $historique = $historique->fetchAll();
        return $historique;
    }
}
