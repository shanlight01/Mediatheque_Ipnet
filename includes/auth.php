<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

function estConnecte(): bool
{
    return isset($_SESSION['utilisateur']['id']);
}

function exigerConnexion(): void
{
    if (!estConnecte()) {
        $prefixe = str_contains($_SERVER['SCRIPT_NAME'] ?? '', '/admin/') ? '../' : '';
        header('Location: ' . $prefixe . 'login.php');
        exit;
    }
}

function utilisateurCourant(): ?array
{
    return $_SESSION['utilisateur'] ?? null;
}
