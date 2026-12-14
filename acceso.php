<?php

session_start();

require_once "config.php";

// Debe haberse registrado o iniciado sesión
if (!isset($_SESSION["id"])) {
    header("Location: index.php");
    exit;
}

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $opcion = $_POST["opcion"] ?? "";

    if ($opcion == "usuario") {

        // PASO 3: conecta con el portafolio (otra dirección)
        header("Location: " . PORTAFOLIO_URL);
        exit;

    } elseif ($opcion == "administrador") {

        if ($_SESSION["id_rol"] == 1) {
            header("Location: admin.php");
            exit;
        }

        $mensaje = "No tienes permiso de administrador.";
    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <div class="contenedor centrado">

        <h1>Hola, <?php echo htmlspecialchars($_SESSION["nombre"]); ?></h1>
        <p>Selecciona cómo quieres entrar</p>

        <?php if ($mensaje != ""): ?>
            <div class="mensaje error"><?php echo htmlspecialchars($mensaje); ?></div>
        <?php endif; ?>

        <form method="POST" class="opciones">
            <button type="submit" name="opcion" value="usuario">Usuario</button>
            <button type="submit" name="opcion" value="administrador">Administrador</button>
        </form>

        <a href="logout.php">Cerrar sesión</a>

    </div>

</body>
</html>
