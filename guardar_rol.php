<?php

session_start();
require_once "db.php";

// Solo el administrador puede cambiar roles
if (!isset($_SESSION["id"]) || $_SESSION["id_rol"] != "1") {
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = (int) ($_POST["id_usuario"] ?? 0);
    $rol = (int) ($_POST["nuevo_rol"] ?? 0);

    // Solo roles válidos y nunca el propio usuario
    if ($id > 0 && $id != $_SESSION["id"] && in_array($rol, [1, 2])) {
        $consulta = $conexion->prepare("UPDATE usuario SET id_rol = :rol WHERE id = :id");
        $consulta->execute([":rol" => $rol, ":id" => $id]);
    }
}

header("Location: admin.php");
exit;
