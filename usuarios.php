<?php
require_once "DB.php";
if (isset($_SESSION['id'])) {
    header("Location: portafolio.php");
    exit();
}

$mensajes = [
    '1' => 'Ese correo ya está registrado o faltan datos.',
    '2' => 'Las contraseñas no coinciden.',
    '3' => 'La contraseña debe tener al menos 8 caracteres.',
    '4' => 'Escribe un correo válido.',
];
$error = $mensajes[$_GET['error'] ?? ''] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario</title>
    <link rel="stylesheet" href="estilos.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <div class="contenedor">
        <h2>Crear <span>Cuenta</span></h2>

        <?php if ($error): ?>
            <div class="alerta"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="guardar.php" method="POST">
            <label>Nombre completo</label>
            <input type="text" name="nombre" required placeholder="Ej. Juana Santos">

            <label>Correo</label>
            <input type="email" name="correo" required placeholder="Ej. juana@gmail.com">

            <label>Contraseña (mínimo 8 caracteres)</label>
            <input type="password" name="password" minlength="8" required placeholder="Crea una contraseña">

            <label>Confirmar contraseña</label>
            <input type="password" name="confirmar" minlength="8" required placeholder="Repite la contraseña">

            <button type="submit" class="btn-verde btn-full"><i class="fas fa-user-plus"></i> Registrarme</button>
        </form>

        <a href="index.php" class="enlace">¿Ya tienes cuenta? Inicia sesión aquí</a>
    </div>
</body>
</html>
