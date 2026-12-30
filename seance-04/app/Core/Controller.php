<?php 
namespace App\Core;
use App\Core\Request;

class Controller{
    protected Request $request;

    public function __construct(Request $request){
        $this->request = $request;
    }

    public function vue($gabarit, $donnees, $title){
    
        extract($donnees);

        ob_start();

        require __DIR__ . '/../Views/' . $gabarit . '.php';
        
        $content = ob_get_clean();

        require __DIR__ . '/../Views/layout.php';
    }

    public function url(string $path = ''){
        return BASE_URL . '/' . ltrim($path, '/');
    }

    public function rediriger(string $path = ''){
        header('Location: ' . $this->url($path));
        exit;
    }

    public function erreur(int $code, array $erreurs): void
    {
        http_response_code($code);
        ob_start();
        require __DIR__ . '/../Views/erreur.php';
        $content = ob_get_clean();
        require __DIR__ . '/../Views/layout.php';
    }


    public function recuperer_flash(): ?array
    {
        
        if (!isset($_SESSION['flash'])) {

            return null;
        }

        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']); 
        return $flash;
    }
}