<?php
if (session_status() === PHP_SESSION_NONE) session_start();

$logueado     = isset($_SESSION["usuario_id"]);
$esAdmin      = $logueado && intval($_SESSION["estatus"] ?? 0) === 1;
$nombreSesion = $_SESSION["nombre"] ?? "Usuario";
$estatusTexto = $logueado
    ? "Estatus: Sesión iniciada (" . htmlspecialchars($nombreSesion) . ")"
    : "Estatus: Sin sesión";

// A dónde lleva el botón Estatus
if ($esAdmin) {
    $estatusHref   = "admin.php";   // tabla de usuarios y administradores
    $estatusTitulo = "Abrir la tabla de usuarios y administradores";
} elseif ($logueado) {
    $estatusHref   = "#";
    $estatusTitulo = "Solo el administrador puede abrir la tabla de usuarios";
} else {
    $estatusHref   = "index.php";   // iniciar sesión
    $estatusTitulo = "Iniciar sesión";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titulo ?? "Portafolio web") ?></title>
    <link rel="stylesheet" href="CSS/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
   <header class="navbar">
    <a href="portafolio.php#Inicio" class="logo"> Kitzia <span> Zamora </span></a>

    <button class="hamburgesa" id="btn-hambur" aria-label="Abrir menú" aria-expanded="false" aria-controls="navmenu"></button>

     <ul class="navmenu" id="navmenu">
        <li><a href="portafolio.php#Inicio">Inicio</a></li>
        <li><a href="portafolio.php#SobreMi">Sobre mí</a></li>
        <li><a href="portafolio.php#Actividades">Proyectos</a></li>
        <li><a href="portafolio.php#Habilidades">Habilidades</a></li>
        <li><a href="portafolio.php#contacto">Contacto</a></li>

        <li class="auth">
            <a
                href="<?= $estatusHref ?>"
                id="btn-estatus-admin"
                class="btn-registro btn-estatus"
                title="<?= $estatusTitulo ?>"
            >
                <?= $estatusTexto ?>
            </a>

            <?php if ($logueado): ?>
            <a href="logout.php" class="btn-logout">Cerrar sesión</a>
            <?php endif; ?>
        </li>
     </ul>
   </header>

