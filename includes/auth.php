<?php
session_start();

function require_login(): void
{
    if (empty($_SESSION['user_id'])) {
        header('Location: index.php'); 
        exit;
    }
}

// Escapes output so user input can't inject HTML/JS (prevents XSS)
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}