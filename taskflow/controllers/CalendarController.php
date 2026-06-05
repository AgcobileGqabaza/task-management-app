<?php

require_once __DIR__ . '/AuthController.php';

class CalendarController
{
    public static function index(): void
    {
        AuthController::ensureAuth();
        require __DIR__ . '/../views/calendar.php';
    }
}
