<?php

require_once __DIR__ . '/../models/Task.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/AuthController.php';

class TaskController
{
    public static function index(): void
    {
        AuthController::ensureAuth();

        $userId = (int)$_SESSION['user_id'];
        $filters = [
            'search' => trim($_GET['search'] ?? ''),
            'category' => $_GET['category'] ?? '',
            'priority' => $_GET['priority'] ?? '',
            'status' => $_GET['status'] ?? '',
        ];

        $tasks = Task::getAll($userId, $filters);
        $categories = Category::getAll();
        require __DIR__ . '/../views/tasks/index.php';
    }

    public static function show(): void
    {
        AuthController::ensureAuth();

        $userId = (int)$_SESSION['user_id'];
        $taskId = (int)($_GET['id'] ?? 0);
        $task = Task::getById($taskId, $userId);

        if (!$task) {
            require __DIR__ . '/../views/404.php';
            return;
        }

        require __DIR__ . '/../views/tasks/show.php';
    }

    public static function create(): void
    {
        AuthController::ensureAuth();

        $categories = Category::getAll();
        $task = null;
        $mode = 'create';
        require __DIR__ . '/../views/tasks/form.php';
    }

    public static function store(): void
    {
        AuthController::ensureAuth();

        $userId = (int)$_SESSION['user_id'];
        $data = [
            'user_id' => $userId,
            'category_id' => (int)($_POST['category_id'] ?? 0),
            'title' => trim($_POST['title'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'priority' => $_POST['priority'] ?? 'Low',
            'status' => $_POST['status'] ?? 'Pending',
            'due_date' => $_POST['due_date'] ?? date('Y-m-d'),
        ];

        Task::create($data);
        redirectTo('tasks');
    }

    public static function edit(): void
    {
        AuthController::ensureAuth();

        $userId = (int)$_SESSION['user_id'];
        $taskId = (int)($_GET['id'] ?? 0);
        $task = Task::getById($taskId, $userId);

        if (!$task) {
            require __DIR__ . '/../views/404.php';
            return;
        }

        $categories = Category::getAll();
        $mode = 'edit';
        require __DIR__ . '/../views/tasks/form.php';
    }

    public static function update(): void
    {
        AuthController::ensureAuth();

        $userId = (int)$_SESSION['user_id'];
        $taskId = (int)($_GET['id'] ?? 0);
        $data = [
            'category_id' => (int)($_POST['category_id'] ?? 0),
            'title' => trim($_POST['title'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'priority' => $_POST['priority'] ?? 'Low',
            'status' => $_POST['status'] ?? 'Pending',
            'due_date' => $_POST['due_date'] ?? date('Y-m-d'),
        ];

        Task::update($taskId, $userId, $data);
        redirectTo('tasks-show', ['id' => $taskId]);
    }

    public static function delete(): void
    {
        AuthController::ensureAuth();

        $userId = (int)$_SESSION['user_id'];
        $taskId = (int)($_GET['id'] ?? 0);
        Task::delete($taskId, $userId);
        redirectTo('tasks');
    }
}
