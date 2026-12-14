<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Evitar caché y bfcache para que el botón "Atrás" nunca muestre sesiones cerradas
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");

// Roles del sistema (coinciden con usuarios.id_rol)
$ROLES = [1 => "Administrador", 2 => "Usuario Estándar"];

require_once __DIR__ . "/config.php";
$host = DB_HOST;
$db   = DB_NAME;
$user = DB_USER;
$pass = DB_PASS;

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    exit("Error de conexión con el servidor.");
}
?>