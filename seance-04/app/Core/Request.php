<?php 
namespace App\Core;
class Request {
        
        public function methode(): string
    {
        return $_SERVER['REQUEST_METHOD'] ?? 'GET';
    }

        public function chemin(): string
    {
        $chemin = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

        return $chemin === '/' ? '/' : rtrim($chemin, '/');
    }

        public function get(string $cle)
    {
        return isset($_GET[$cle]) && is_string($_GET[$cle])
            ? trim($_GET[$cle])
            : null;
    }

        public function post(string $cle)
    {
        return isset($_POST[$cle]) && is_string($_POST[$cle])
            ? trim($_POST[$cle])
            : null;
    }
}
