<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/models/Database.php';
require_once __DIR__ . '/models/User.php';
require_once __DIR__ . '/models/Category.php';
require_once __DIR__ . '/models/Task.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/DashboardController.php';
require_once __DIR__ . '/controllers/TaskController.php';
require_once __DIR__ . '/controllers/CategoryController.php';
require_once __DIR__ . '/controllers/ProfileController.php';
require_once __DIR__ . '/controllers/CalendarController.php';

if (empty($_SESSION['user_id']) && !empty($_COOKIE['remember_me'])) {
    $rememberedUser = User::findById((int)$_COOKIE['remember_me']);
    if ($rememberedUser) {
        $_SESSION['user_id'] = $rememberedUser->id;
    }
}

$page = $_GET['page'] ?? 'landing';
$method = $_SERVER['REQUEST_METHOD'];

switch ($page) {
    case 'landing':
        require __DIR__ . '/views/landing.php';
        break;
    case 'login':
        if ($method === 'POST') {
            AuthController::login();
        } else {
            AuthController::showLogin();
        }
        break;
    case 'register':
        if ($method === 'POST') {
            AuthController::register();
        } else {
            AuthController::showRegister();
        }
        break;
    case 'logout':
        AuthController::logout();
        break;
    case 'dashboard':
        DashboardController::index();
        break;
    case 'tasks':
        TaskController::index();
        break;
    case 'tasks-create':
        if ($method === 'POST') {
            TaskController::store();
        } else {
            TaskController::create();
        }
        break;
    case 'tasks-edit':
        if ($method === 'POST') {
            TaskController::update();
        } else {
            TaskController::edit();
        }
        break;
    case 'tasks-show':
        TaskController::show();
        break;
    case 'tasks-delete':
        TaskController::delete();
        break;
    case 'categories':
        if ($method === 'POST') {
            CategoryController::store();
        } else {
            CategoryController::index();
        }
        break;
    case 'categories-edit':
        if ($method === 'POST') {
            CategoryController::update();
        } else {
            redirectTo('categories', ['edit' => $_GET['id'] ?? 0]);
        }
        break;
    case 'categories-delete':
        CategoryController::delete();
        break;
    case 'profile':
        ProfileController::index();
        break;
    case 'calendar':
        CalendarController::index();
        break;
    case 'settings':
        require __DIR__ . '/views/settings.php';
        break;
    default:
        require __DIR__ . '/views/404.php';
        break;
}
