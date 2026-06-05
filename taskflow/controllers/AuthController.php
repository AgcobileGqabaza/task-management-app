<?php

require_once __DIR__ . '/../models/User.php';

class AuthController
{
    public static function ensureGuest(): void
    {
        if (!empty($_SESSION['user_id'])) {
            redirectTo('dashboard');
        }
    }

    public static function ensureAuth(): void
    {
        if (empty($_SESSION['user_id'])) {
            redirectTo('login');
        }
    }

    public static function showLogin(): void
    {
        self::ensureGuest();
        require __DIR__ . '/../views/login.php';
    }

    public static function showRegister(): void
    {
        self::ensureGuest();
        require __DIR__ . '/../views/register.php';
    }

    public static function login(): void
    {
        self::ensureGuest();

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $remember = isset($_POST['remember']);

        if (empty($email) || empty($password)) {
            $_SESSION['error'] = 'Please enter both email and password.';
            require __DIR__ . '/../views/login.php';
            return;
        }

        $user = User::authenticate($email, $password);

        if (!$user) {
            $_SESSION['error'] = 'Invalid email or password.';
            require __DIR__ . '/../views/login.php';
            return;
        }

        $_SESSION['user_id'] = $user->id;
        if ($remember) {
            setcookie('remember_me', $user->id, time() + 60 * 60 * 24 * 30, '/');
        }

        redirectTo('dashboard');
    }

    public static function register(): void
    {
        self::ensureGuest();

        $fullName = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if ($fullName === '' || $email === '' || $password === '' || $confirm === '') {
            $_SESSION['error'] = 'All fields are required.';
            require __DIR__ . '/../views/register.php';
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error'] = 'Please enter a valid email address.';
            require __DIR__ . '/../views/register.php';
            return;
        }

        if ($password !== $confirm) {
            $_SESSION['error'] = 'Passwords do not match.';
            require __DIR__ . '/../views/register.php';
            return;
        }

        if (User::findByEmail($email)) {
            $_SESSION['error'] = 'That email is already registered.';
            require __DIR__ . '/../views/register.php';
            return;
        }

        $user = User::create([
            'full_name' => $fullName,
            'email' => $email,
            'password' => $password,
        ]);

        $_SESSION['user_id'] = $user->id;
        redirectTo('dashboard');
    }

    public static function logout(): void
    {
        session_destroy();
        setcookie('remember_me', '', time() - 3600, '/');
        redirectTo('landing');
    }
}
