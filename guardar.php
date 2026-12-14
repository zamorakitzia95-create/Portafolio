<?php
require_once "DB.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre    = trim($_POST['nombre'] ?? '');
    $correo    = trim($_POST['correo'] ?? '');
    $password  = trim($_POST['password'] ?? '');
    $confirmar = trim($_POST['confirmar'] ?? '');

    if ($nombre === '' || $correo === '' || $password === '') {
        header("Location: usuarios.php?error=1");
        exit();
    }
    if (strlen($password) < 8) {
        header("Location: usuarios.php?error=3");
        exit();
    }
    if ($password !== $confirmar) {
        header("Location: usuarios.php?error=2");
        exit();
    }

    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        header("Location: usuarios.php?error=4");
        exit();
    }

    $check = $pdo->prepare("SELECT id FROM usuarios WHERE correo = :correo");
    $check->execute([':correo' => $correo]);
    if ($check->fetch()) {
        header("Location: usuarios.php?error=1");
        exit();
    }

    // Todo usuario nuevo recibe el rol estándar (id_rol = 2) y cuenta activa (estatus = 1)
    $id_rol = 2;

    // Cifrado obligatorio con bcrypt (PASSWORD_DEFAULT)
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (nombre, correo, password, id_rol, estatus)
            VALUES (:nombre, :correo, :password, :id_rol, 1)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nombre'   => $nombre,
        ':correo'   => $correo,
        ':password' => $passwordHash,
        ':id_rol'   => $id_rol
    ]);

    header("Location: index.php?registrado=1");
    exit();
} else {
    header("Location: usuarios.php");
    exit();
}
