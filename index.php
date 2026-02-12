<?php

spl_autoload_register(function($class) {
    $dirs = [
        'Controller',
        'Core', 
        'Interfaces',
        'Repository',
        'Service',
        'Storage'
    ];
    
    foreach ($dirs as $dir) {
        $file = __DIR__ . '/' . $dir . '/' . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

$storage = new FileStorage('storage.json');
$numberRepo = new NumberRepository($storage);
$idGenerator = new IdGenerator();
$randomGenerator = new RandomGenerator();

$randomController = new RandomController($numberRepo, $idGenerator, $randomGenerator);
$getController = new GetController($numberRepo);

$router = new Router();
$router->addRoute('POST', '/random', [$randomController, 'handle']);
$router->addRoute('GET', '/get', function() use ($getController) {
    $id = $_GET['id'] ?? '';
    return $getController->handle($id);
});

$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$handler = $router->dispatch($method, $path);

header('Content-Type: application/json');

if ($handler) {
    $result = call_user_func($handler);
    echo json_encode($result);
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Not found']);
}