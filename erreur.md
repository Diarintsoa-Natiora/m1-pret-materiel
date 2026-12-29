Probleme :

E:\S7\Mr Rojo\RemiseNiveau\m1-pret-materiel\seance-04\app>php essai.php
PHP Fatal error:  Uncaught Error: Class "App\Models\Equipement" not found in E:\S7\Mr Rojo\RemiseNiveau\m1-pret-materiel\seance-04\app\essai.php:4
Stack trace:
#0 {main}
  thrown in E:\S7\Mr Rojo\RemiseNiveau\m1-pret-materiel\seance-04\app\essai.php on line 4

Fatal error: Uncaught Error: Class "App\Models\Equipement" not found in E:\S7\Mr Rojo\RemiseNiveau\m1-pret-materiel\seance-04\app\essai.php:4
Stack trace:
#0 {main}
  thrown in E:\S7\Mr Rojo\RemiseNiveau\m1-pret-materiel\seance-04\app\essai.php on line 4

solution:

require __DIR__ . '/../config/config.php';
require __DIR__ . '/autoload.php';


erreur :
Warning: require(E:\S7\Mr Rojo\RemiseNiveau\m1-pret-materiel\seance-04\config/../public/app/autoload.php): Failed to open stream: No such file or directory in E:\S7\Mr Rojo\RemiseNiveau\m1-pret-materiel\seance-04\public\index.php on line 3

Fatal error: Uncaught Error: Failed opening required 'E:\S7\Mr Rojo\RemiseNiveau\m1-pret-materiel\seance-04\config/../public/app/autoload.php' (include_path='E:\S5\Serveur\Php\php\PEAR') in E:\S7\Mr Rojo\RemiseNiveau\m1-pret-materiel\seance-04\public\index.php:3 Stack trace: #0 {main} thrown in E:\S7\Mr Rojo\RemiseNiv
solution:
manque le name space en haut

erreur 

Fatal error: Uncaught Error: Class "App\Controllers\Controller" not found in E:\S7\Mr Rojo\RemiseNiveau\m1-pret-materiel\seance-04\app\Controllers\AccueilController.php:4 Stack trace: #0 E:\S7\Mr Rojo\RemiseNiveau\m1-pret-materiel\seance-04\app\autoload.php(10): require() #1 E:\S7\Mr Rojo\RemiseNiveau\m1-pret-materiel\seance-04\app\Core\Router.php(33): {closure}('App\\Controllers...') #2 E:\S7\Mr Rojo\RemiseNiveau\m1-pret-materiel\seance-04\public\index.php(10): App\Core\Router->repartir(Object(App\Core\Request)) #3 {main} thrown in E:\S7\Mr Rojo\RemiseNiveau\m1-pret-materiel\seance-04\app\Controllers\AccueilController.php on line 4

solution : utilise use App\core\controller

probleme : j'obtien plusieurs page qui s'ecrase , des que j'accede a `localhost:8000`
solution , il manquqit un return ici:

            array_shift($trouve);
            [$controleur, $methode_controleur] = $action;

            $instance = new $controleur($request);

            $instance->$methode_controleur(...$trouve);
            return;
        }

erreur :
Fatal error: Uncaught Error: Using $this when not in object context in E:\S7\Mr Rojo\RemiseNiveau\m1-pret-materiel\seance-04\app\Models\Equipement.php:63 Stack trace: #0 E:\S7\Mr Rojo\RemiseNiveau\m1-pret-materiel\seance-04\app\Controllers\EquipementController.php(32): App\Models\Equipement::historique(4) #1 E:\S7\Mr Rojo\RemiseNiveau\m1-pret-materiel\seance-04\app\Core\Router.php(35): App\Controllers\EquipementController->detail(4) #2 E:\S7\Mr Rojo\RemiseNiveau\m1-pret-materiel\seance-04\public\index.php(10): App\Core\Router->repartir(Object(App\Core\Request)) #3 {main} thrown in E:\S7\Mr Rojo\RemiseNiveau\m1-pret-materiel\seance-04\app\Models\Equipement.php on line 63

solution : ne pas utiliser $this-> a l'interieur d;une methode static

