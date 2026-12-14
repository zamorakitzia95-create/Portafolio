<?php
require_once "DB.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo   = trim($_POST['correo'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // Tabla real: usuarios (id, nombre, usuario, password, id_rol, correo, estatus)
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE correo = :correo LIMIT 1");
    $stmt->execute([':correo' => $correo]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verifica mediante el hash bcrypt almacenado en la BD
    if ($user && password_verify($password, $user['password'])) {
        // estatus: 1 = cuenta activa, 0 = restringida
        if (intval($user['estatus']) === 0) {
            header("Location: index.php?restringido=1");
            exit();
        }

        session_regenerate_id(true);

        $idRol = intval($user['id_rol']);

        $_SESSION['id']         = $user['id'];
        $_SESSION['usuario_id'] = $user['id'];
        $_SESSION['nombre']     = $user['nombre'];
        $_SESSION['usuario']    = $user['correo'];
        $_SESSION['id_rol']     = $idRol;
        $_SESSION['rol_nombre'] = $ROLES[$idRol] ?? 'Usuario Estándar';
        // En sesión, "estatus" indica el nivel de rol: 1 = administrador, 2 = usuario estándar
        $_SESSION['estatus']    = ($idRol === 1) ? 1 : 2;

        if ($_SESSION['estatus'] === 1) {
            header("Location: admin.php");
        } else {
            header("Location: portafolio.php");
        }
        exit();
    } else {
        header("Location: index.php?error=1");
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}
?>
