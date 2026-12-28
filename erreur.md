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
