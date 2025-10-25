<?php
// public/index.php
require_once '../app/config/config.php';

// ¡NUEVO! Cargar la clase de base de datos
// De lo contrario, los controladores no podrán instanciarla.
require_once '../app/core/Database.php';

$url = isset($_GET['url']) ? $_GET['url'] : 'book/index';
$url = explode('/', filter_var( rtrim($url, '/'),FILTER_SANITIZE_URL));

$controllerName = ucfirst($url[0]) . 'Controller';
$methodName = isset($url[1]) ? $url[1] : 'index';
$controllerFile = '../app/controllers/' . $controllerName . '.php';

if(file_exists($controllerFile)) {
    require_once $controllerFile;

    // ¡NUEVO! Verificar si la clase existe
    if (class_exists($controllerName)) {
        $controller = new $controllerName();

        // ¡NUEVO! Verificar si el método existe [cite: 262-263]
        if (method_exists($controller, $methodName)) {
            $controller->$methodName();
        } else {
            echo "Error 404: Método no encontrado.";
        }
    } else {
        echo "Error 404: Clase controladora no encontrada.";
    }
} else {
    echo "Error 404: Controlador no encontrado.";
}
?>