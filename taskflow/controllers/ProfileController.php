<?php

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/AuthController.php';

class ProfileController
{
    public static function index(): void
    {
        AuthController::ensureAuth();
        $user = User::findById((int)$_SESSION['user_id']);

        require __DIR__ . '/../views/profile.php';
    }
}
