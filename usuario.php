<?php

session_start();
require_once "config.php";

// Verificar que haya iniciado sesión
if (!isset($_SESSION["id"])) {
    header("Location: index.php");
    exit;
}

// Si es administrador, mandarlo a su panel
if ($_SESSION["id_rol"] == "1") {
    header("Location: admin.php");
    exit;
}

// Cualquier otro rol que no sea usuario, fuera
if ($_SESSION["id_rol"] != "2") {
    header("Location: index.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de usuario</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <div class="contenedor centrado">

        <h1>Bienvenido, <?php echo htmlspecialchars($_SESSION["nombre"]); ?></h1>

        <div class="mensaje exito">Has iniciado sesión correctamente.</div>

        <p>Tu rol es: <span class="activo">Usuario</span></p>

        <a href="<?php echo PORTAFOLIO_URL; ?>" class="btn-principal">Ir al portafolio</a>
        <br>
        <a href="logout.php">Cerrar sesión</a>

    </div>

</body>
</html>
