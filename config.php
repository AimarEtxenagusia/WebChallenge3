<?php
// config.php

// ---- SESSION SECURITY ----
// IMPORTANT: Esto debe ir ANTES de session_start(), o no funciona.

session_set_cookie_params([
    'httponly' => true,     // evita acceso desde JavaScript (prevención XSS → session hijacking)
    'secure'   => false,    // ponlo a true si usas HTTPS
    'samesite' => 'Lax'     // previene CSRF en la mayoría de casos
]);

session_start();

// ---- DATABASE (PDO SEGURO) ----

$dsn = "mysql:host=localhost;dbname=webshop;charset=utf8mb4";
$dbUser = "root";
$dbPass = "";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,          // errores como excepciones
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,      // fetch seguro por defecto
    PDO::ATTR_EMULATE_PREPARES => false                    // prepared statements reales (mejor contra SQLi)
];

try {
    $pdo = new PDO($dsn, $dbUser, $dbPass, $options);
} catch (PDOException $e) {
    die("Database error.");
    // 🔒 No mostramos mensaje exacto al usuario para evitar filtrar información sensible.
}

// ---- HELPERS ----

function current_user_id(): ?int {
    return $_SESSION['user_id'] ?? null;
}
