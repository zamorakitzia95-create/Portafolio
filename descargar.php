<?php
require_once "DB.php";

$proyectos = require __DIR__ . "/includes/proyectos.php";
$id   = $_GET["id"] ?? "";
$modo = ($_GET["modo"] ?? "") === "ver" ? "ver" : "descargar";

// Solo se pueden pedir archivos de la lista (no se acepta ninguna ruta)
if (!isset($proyectos[$id])) {
    http_response_code(404);
    exit("Archivo no encontrado.");
}

// Para DESCARGAR hay que tener sesión iniciada y cuenta activa.
// Para VER (vista previa en visor.php) no se necesita sesión.
if ($modo === "descargar") {
    if (!isset($_SESSION["usuario_id"])) {
        http_response_code(403);
        exit("Inicia sesión para descargar.");
    }
    $q = $pdo->prepare("SELECT estatus FROM usuarios WHERE id = :id");
    $q->execute([":id" => $_SESSION["usuario_id"]]);
    $activo = $q->fetchColumn();  // estatus: 1 = activo, 0 = restringido
    if ($activo === false || intval($activo) === 0) {
        http_response_code(403);
        exit("Tu cuenta no tiene permiso para descargar.");
    }
}

$archivo = $proyectos[$id]["archivo"];
$ruta = __DIR__ . "/Archivos/" . $archivo;

if (!is_file($ruta)) {
    http_response_code(404);
    exit("El archivo todavía no está disponible.");
}

header("Content-Type: application/pdf");
header('Content-Disposition: ' . ($modo === "ver" ? "inline" : "attachment") . '; filename="' . $archivo . '"');
header("Content-Length: " . filesize($ruta));
readfile($ruta);
exit;
