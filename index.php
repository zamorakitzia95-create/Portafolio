<?php
require_once "DB.php";

// Si el usuario estaba conectado y retrocedió con el botón "Atrás" hasta aquí, cerrar su sesión por seguridad
if (isset($_SESSION['usuario_id']) || isset($_SESSION['id'])) {
    session_unset();
    session_destroy();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Portafolio Kitzia Zamora</title>
    <link rel="stylesheet" href="estilos.css?v=3">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <div class="contenedor">
        <h2>Iniciar <span>Sesión</span></h2>

        <?php if (isset($_GET['error'])): ?>
            <div class="alerta">Correo o contraseña incorrectos.</div>
        <?php endif; ?>

        <?php if (isset($_GET['restringido'])): ?>
            <div class="alerta-warning">
                <i class="fas fa-ban"></i> Tu cuenta ha sido <strong>restringida/inactivada</strong> por el administrador.
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['eliminado'])): ?>
            <div class="alerta">
                <i class="fas fa-user-times"></i> Tu cuenta fue <strong>eliminada</strong> del sistema por el administrador.
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['registrado'])): ?>
            <div class="exito">
                <i class="fas fa-check-circle"></i> Registro exitoso. Ya puedes iniciar sesión.
            </div>
        <?php endif; ?>

        <form action="validar.php" method="POST">
            <label for="correo">Correo</label>
            <input type="email" id="correo" name="correo" required placeholder="Ingresa tu correo" autocomplete="off">

            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" required placeholder="Ingresa tu contraseña">

            <button type="submit" class="btn-full">
                <i class="fas fa-sign-in-alt"></i> Entrar
            </button>
        </form>

        <a href="usuarios.php" class="enlace">¿No tienes cuenta? Regístrate aquí</a>
        <a href="portafolio.php" class="enlace" style="color: var(--texto-secundario); margin-top: 8px;">
            <i class="fas fa-arrow-left"></i> Volver al Portafolio
        </a>
    </div>
</body>
</html>
