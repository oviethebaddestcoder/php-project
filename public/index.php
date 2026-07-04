<?php

declare(strict_types=1);

session_start();

// ---------------------------------------------------------------
// Bootstrap
// ---------------------------------------------------------------
$ROOT = dirname(__DIR__);

$APP = require $ROOT . '/config/app.php';
$BASE_URL = $APP['base_url'];

// Simple autoloader for core/controllers/models.
spl_autoload_register(function ($class) use ($ROOT) {
    $paths = [
        "$ROOT/app/core/$class.php",
        "$ROOT/app/controllers/$class.php",
        "$ROOT/app/models/$class.php",
    ];
    foreach ($paths as $path) {
        if (file_exists($path)) {
            require $path;
            return;
        }
    }
});

// ---------------------------------------------------------------
// Routes
// ---------------------------------------------------------------
$router = new Router();

// Public / auth
$router->get('/', ['AuthController', 'showLogin']);
$router->get('/login', ['AuthController', 'showLogin']);
$router->post('/login', ['AuthController', 'login']);
$router->get('/register', ['AuthController', 'showRegister']);
$router->post('/register', ['AuthController', 'register']);
$router->get('/logout', ['AuthController', 'logout']);

// Student
$router->get('/student/dashboard', ['StudentController', 'dashboard']);
$router->get('/student/requests/new', ['StudentController', 'showNewRequest']);
$router->post('/student/requests', ['StudentController', 'createRequest']);
$router->get('/student/requests/{id}', ['StudentController', 'showRequest']);
$router->post('/student/requests/{id}/delete', ['StudentController', 'deleteRequest']);
$router->get('/student/search', ['StudentController', 'showSearch']);
$router->get('/student/search/results', ['StudentController', 'search']);
$router->get('/student/profile', ['StudentController', 'showProfile']);
$router->post('/student/profile', ['StudentController', 'updateProfile']);

// Admin
$router->get('/admin/dashboard', ['AdminController', 'dashboard']);
$router->get('/admin/requests/{id}', ['AdminController', 'showRequest']);
$router->post('/admin/requests/{id}/status', ['AdminController', 'updateRequestStatus']);
$router->post('/admin/requests/{id}/delete', ['AdminController', 'deleteRequest']);
$router->post('/admin/requests/{id}/units', ['AdminController', 'addUnit']);
$router->post('/admin/units/{id}', ['AdminController', 'updateUnit']);
$router->post('/admin/units/{id}/delete', ['AdminController', 'deleteUnit']);
$router->get('/admin/search', ['AdminController', 'showSearch']);
$router->get('/admin/logs', ['AdminController', 'logs']);

// ---------------------------------------------------------------
// Dispatch
// ---------------------------------------------------------------
$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
