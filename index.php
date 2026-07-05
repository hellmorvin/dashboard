<?php
ob_start();
header('Content-Type: text/html; charset=utf-8');
define('ROOT', __DIR__);

// Определяем базовый URL для OpenServer / локального хоста
$scriptName = dirname($_SERVER['SCRIPT_NAME'] ?? '/');
$scriptName = rtrim(str_replace('\\', '/', $scriptName), '/');
$scriptName = $scriptName ?: '/';
$base = $scriptName;
define('BASE_URL', $base);

session_start();

$APP = ROOT . "/app";
spl_autoload_register(function($class) use ($APP) {
    if (strpos($class, "App\\") === 0) {
        $rel = substr(str_replace("App\\", "", $class), 0);
        $file = $APP . "/" . str_replace("\\", "/", $rel) . ".php";
        if (file_exists($file)) require $file;
    }
});

// Получаем URI относительно корня проекта
$uri = rtrim(parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH), "/");
// Убираем базовый путь (для OpenServer / подпапок)
if (!empty($scriptName) && $scriptName !== '/' && strpos($uri, $scriptName) === 0) {
    $uri = substr($uri, strlen($scriptName));
}
$uri = $uri ?: "/";

$method = $_SERVER["REQUEST_METHOD"];

$matched = false;
$routes = [
    ["GET",  "/",                         "Auth@login"],
    ["GET",  "/auth/login",               "Auth@login"],
    ["POST", "/auth/login",               "Auth@authenticate"],
    ["GET",  "/auth/register",            "Auth@register"],
    ["POST", "/auth/register",            "Auth@create"],
    ["GET",  "/auth/logout",              "Auth@logout"],
    ["GET",  "/dashboard",                "Dashboard@index"],
    ["GET",  "/dashboard/api/stats",      "Dashboard@apiStats"],
    ["GET",  "/dashboard/api/activities", "Dashboard@apiActivities"],
    ["GET",  "/users",                    "Users@index"],
    ["GET",  "/users/{id}",               "Users@show"],
    ["POST", "/users/{id}/role",          "Users@updateRole"],
    ["POST", "/users/{id}/toggle-status", "Users@toggleStatus"],
    ["POST", "/users/{id}/delete",        "Users@delete"],
    ["GET",  "/settings/profile",         "Settings@profile"],
    ["POST", "/settings/profile",         "Settings@updateProfile"],
    ["POST", "/settings/password",        "Settings@changePassword"],
];

foreach ($routes as $route) {
    if ($route[0] !== $method) continue;
    $routePath = $route[1];
    $routeHandler = $route[2];
    if (strpos($routePath, "{") !== false) {
        $pattern = preg_replace("#\{(\w+)\}#", "([^/]+)", $routePath);
        $pattern = "#^" . $pattern . "$#";
        if (preg_match($pattern, $uri, $matches)) {
            array_shift($matches);
            list($controller, $action) = explode("@", $routeHandler);
            $controllerClass = "App\\Controllers\\{$controller}Controller";
            if (class_exists($controllerClass) && method_exists($controllerClass, $action)) {
                $obj = new $controllerClass();
                call_user_func_array([$obj, $action], $matches);
                $matched = true;
                break;
            }
        }
    } else {
        if ($uri === $routePath) {
            list($controller, $action) = explode("@", $routeHandler);
            $controllerClass = "App\\Controllers\\{$controller}Controller";
            if (class_exists($controllerClass) && method_exists($controllerClass, $action)) {
                $obj = new $controllerClass();
                call_user_func([$obj, $action]);
                $matched = true;
                break;
            }
        }
    }
}

if (!$matched) {
    http_response_code(404);
    echo "<!DOCTYPE html><html><head><meta charset='utf-8'><title>404</title></head><body>";
    echo "<h1>404 — Not found</h1><p>Запрашиваемая страница не найдена.</p>";
    echo "</body></html>";
}