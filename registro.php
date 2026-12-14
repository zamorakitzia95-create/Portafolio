<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear cuenta</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <div class="contenedor centrado">

        <h1>Crear cuenta</h1>

        <form action="guardar.php" method="POST" class="formulario">

            <label>Nombre:</label>
            <input type="text" name="nombre" autocomplete="name" required>

            <label>Correo electrónico:</label>
            <input type="email" name="correo" autocomplete="email" required>

            <label>Contraseña:</label>
            <input type="password" name="password" autocomplete="new-password" required>

            <button type="submit">Crear cuenta</button>

        </form>

        <hr class="divisor">

        <a href="index.php" class="btn-secundario">Ya tengo una cuenta</a>

    </div>

</body>
</html>
