<?php

session_start();
require_once "db.php";

// Solo el administrador puede bloquear o permitir la entrada
if (!isset($_SESSION["id"]) || $_SESSION["id_rol"] != "1") {
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = (int) ($_POST["id_usuario"] ?? 0);

    // Nunca puede bloquearse a sí mismo
    if ($id > 0 && $id != $_SESSION["id"]) {
        // Alterna: 1 pasa a 0 y 0 pasa a 1
        $consulta = $conexion->prepare("UPDATE usuario SET estatus = 1 - estatus WHERE id = :id");
        $consulta->execute([":id" => $id]);
    }
}

header("Location: admin.php");
exit;
