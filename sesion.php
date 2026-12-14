<?php
// Lo consulta el portafolio para saber si hay sesión y de qué rol es.
session_start();
require_once "config.php";

// Permitir que el portafolio (otra dirección) lo lea
$p = parse_url(PORTAFOLIO_URL);
$origen = $p["scheme"] . "://" . $p["host"] . (isset($p["port"]) ? ":" . $p["port"] : "");
header("Access-Control-Allow-Origin: " . $origen);
header("Access-Control-Allow-Credentials: true");
header("Content-Type: application/json; charset=utf-8");

echo json_encode([
    "logueado" => isset($_SESSION["id"]),
    "nombre"   => $_SESSION["nombre"] ?? null,
    "id_rol"   => isset($_SESSION["id_rol"]) ? (int) $_SESSION["id_rol"] : null
]);
