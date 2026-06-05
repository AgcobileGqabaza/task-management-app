<?php

require_once __DIR__ . '/../models/Task.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/AuthController.php';

class DashboardController
{
    public static function index(): void
    {
        AuthController::ensureAuth();

        $userId = (int)$_SESSION['user_id'];
        $stats = Task::getStats($userId);
        $recentTasks = Task::getRecent($userId);
        $categories = Category::getAll();
        $currentDate = date('F j, Y');
        require __DIR__ . '/../views/dashboard.php';
    }
}
