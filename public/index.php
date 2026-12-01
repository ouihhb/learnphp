<?php



$asset = realpath(__DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
if (PHP_SAPI === 'cli-server' && $asset && is_file($asset)
    && str_starts_with($asset, __DIR__ . DIRECTORY_SEPARATOR)
    && preg_match('/\.(?:png|jpg|jpeg|gif|svg|ico|js|css|map)$/i', $asset)) {
    return false;
}



spl_autoload_register(function ($class) {
    $class = substr($class, 4);
    $class = str_replace('\\', '/', $class);
    require_once __DIR__ . "/../src/$class.php";
});

use App\Router;

session_start();
require __DIR__ . '/../helpers.php';
require __DIR__ . '/../routes.php';

$router = new Router($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
$match = $router->match();
if($match) {
    if(is_callable($match['action'])) {
        call_user_func($match['action']);
    } else if (is_array($match['action'])){
        $class = $match['action'][0];
        $controller = new $class();
        $method = $match['action'][1];
        $controller->$method();
    }
} else {
    $allowed = $router->allowedMethods();
    if ($allowed) {
        header('Allow: ' . implode(', ', $allowed));
        abort_request(405, 'This action does not support that request method.');
    }
    abort_request(404, 'Page not found.');
}
