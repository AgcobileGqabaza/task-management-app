<?php

require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/AuthController.php';

class CategoryController
{
    public static function index(): void
    {
        AuthController::ensureAuth();

        $categories = Category::getAll();
        $editCategory = null;
        if (!empty($_GET['edit'])) {
            $editCategory = Category::findById((int)$_GET['edit']);
        }

        require __DIR__ . '/../views/categories/index.php';
    }

    public static function store(): void
    {
        AuthController::ensureAuth();

        $name = trim($_POST['name'] ?? '');
        if ($name !== '') {
            Category::create($name);
        }

        redirectTo('categories');
    }

    public static function update(): void
    {
        AuthController::ensureAuth();

        $id = (int)($_GET['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        if ($name !== '' && $id > 0) {
            Category::update($id, $name);
        }

        redirectTo('categories');
    }

    public static function delete(): void
    {
        AuthController::ensureAuth();

        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            Category::delete($id);
        }

        redirectTo('categories');
    }
}
