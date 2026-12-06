<?php
/*
 * Name: Abdullah Aljadani
 * ID: 2342239
 * CPIT-405 Lab 10 - Helpers shared by the controllers
 */

// Views refuse to run unless a controller loaded them
define('APP_RUNNING', true);

// Escapes text before it is printed into HTML (prevents XSS)
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

// Shows views/<name>.php with the given variables
function render(string $_view, array $_data = []): void
{
    extract($_data, EXTR_SKIP);
    require __DIR__ . '/../views/' . $_view . '.php';
}

// A number from the POST body between $min and $max (one decimal place), or null if invalid
function readNumber(string $key, float $min, float $max): ?float
{
    $value = filter_var(trim((string) ($_POST[$key] ?? '')), FILTER_VALIDATE_FLOAT);
    if ($value === false || $value < $min || $value > $max) {
        return null;
    }
    return round($value, 1);
}

// Shown when MariaDB is not running or the database was not imported
function renderDatabaseError(): void
{
    http_response_code(500);
    render('error', [
        'pageTitle'  => 'Database error',
        'activePage' => '',
        'message'    => 'Could not reach the nba_stats database. Start MySQL in the XAMPP Control Panel '
                      . 'and import Documents/db-install-statements.sql in phpMyAdmin.',
    ]);
}
