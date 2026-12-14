<?php
require_once "DB.php";

// Middleware de autorización: solo permite acceso al rol Administrador (estatus === 1)
if (!isset($_SESSION['estatus']) || intval($_SESSION['estatus']) !== 1) {
    http_response_code(403);
    if (isset($_SESSION['id'])) {
        exit('<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>403 Forbidden</title><link rel="stylesheet" href="estilos.css?v=3"></head><body><div class="contenedor" style="text-align:center;"><h2 style="color:var(--rojo);">403 Forbidden</h2><p style="margin:15px 0;color:var(--texto-secundario);">Acceso denegado: No tienes permisos de Administrador para entrar a esta ruta.</p><a href="portafolio.php" class="btn">Volver al Portafolio</a></div></body></html>');
    }
    header("Location: index.php");
    exit();
}

$mensajeExito = "";
$mensajeError = "";

// 1. AGREGAR NUEVO USUARIO (cifrando contraseña con bcrypt y eligiendo estado inicial)
if (isset($_POST['crear_usuario'])) {
    $nombre   = trim($_POST['nombre'] ?? '');
    $usuario  = trim($_POST['correo'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $id_rol   = intval($_POST['id_rol'] ?? 2);
    $activo   = intval($_POST['activo'] ?? 1) === 1 ? 1 : 0;

    if (!empty($nombre) && !empty($usuario) && !empty($password)) {
        $check = $pdo->prepare("SELECT id FROM usuarios WHERE correo = :u");
        $check->execute([':u' => $usuario]);
        if ($check->fetch()) {
            $mensajeError = "El correo '$usuario' ya está registrado.";
        } else {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $pdo->prepare("INSERT INTO usuarios (nombre, correo, password, id_rol, estatus) VALUES (:n, :u, :p, :r, :a)");
            $ins->execute([':n' => $nombre, ':u' => $usuario, ':p' => $passwordHash, ':r' => $id_rol, ':a' => $activo]);
            $mensajeExito = "Usuario '$usuario' creado correctamente con contraseña cifrada.";
        }
    }
}

// 2. EDITAR USUARIO (si se escribe nueva contraseña la cifra con bcrypt; si se deja vacía conserva la actual)
if (isset($_POST['editar_usuario'])) {
    $idEdit   = intval($_POST['id_edit']);
    $nombre   = trim($_POST['nombre'] ?? '');
    $usuario  = trim($_POST['correo'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $id_rol   = intval($_POST['id_rol'] ?? 2);

    if (!empty($nombre) && !empty($usuario)) {
        // Evitar que el administrador se quite su propio rol de administrador
        if ($idEdit === intval($_SESSION['id']) && $id_rol !== intval($_SESSION['id_rol'])) {
            $mensajeError = "No puedes cambiar tu propio rol de Administrador.";
        } else {
            if (!empty($password)) {
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                $upd = $pdo->prepare("UPDATE usuarios SET nombre = :n, correo = :u, password = :p, id_rol = :r WHERE id = :id");
                $upd->execute([':n' => $nombre, ':u' => $usuario, ':p' => $passwordHash, ':r' => $id_rol, ':id' => $idEdit]);
            } else {
                $upd = $pdo->prepare("UPDATE usuarios SET nombre = :n, correo = :u, id_rol = :r WHERE id = :id");
                $upd->execute([':n' => $nombre, ':u' => $usuario, ':r' => $id_rol, ':id' => $idEdit]);
            }
            $mensajeExito = "Datos actualizados correctamente.";
        }
    }
}

// 3. SWITCH ESTADO (ACTIVO / INACTIVO)
if (isset($_GET['toggle_estado']) && isset($_GET['id'])) {
    $idTarget = intval($_GET['id']);
    if ($idTarget !== intval($_SESSION['id'])) {
        $nuevoEstado = intval($_GET['toggle_estado']) === 1 ? 1 : 0;
        $stmt = $pdo->prepare("UPDATE usuarios SET estatus = :activo WHERE id = :id");
        $stmt->execute([':activo' => $nuevoEstado, ':id' => $idTarget]);
    }
    header("Location: admin.php");
    exit();
}

// 4. ELIMINAR USUARIO
if (isset($_GET['eliminar'])) {
    $idDel = intval($_GET['eliminar']);
    if ($idDel !== intval($_SESSION['id'])) {
        $del = $pdo->prepare("DELETE FROM usuarios WHERE id = :id");
        $del->execute([':id' => $idDel]);
    }
    header("Location: admin.php?eliminado_ok=1");
    exit();
}

$roles = [];
foreach ($ROLES as $idR => $nomR) { $roles[] = ['id' => $idR, 'descripcion' => $nomR]; }

$usuarioEditar = null;
if (isset($_GET['editar'])) {
    $stmtEd = $pdo->prepare("SELECT * FROM usuarios WHERE id = :id");
    $stmtEd->execute([':id' => intval($_GET['editar'])]);
    $usuarioEditar = $stmtEd->fetch(PDO::FETCH_ASSOC);
}

$sql = "SELECT id, nombre, correo, password, estatus AS activo,
               CASE id_rol WHEN 1 THEN 'Administrador' ELSE 'Usuario Estándar' END AS rol
        FROM usuarios
        ORDER BY id ASC";
$listaUsuarios = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administrador</title>
    <link rel="stylesheet" href="estilos.css?v=3">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <div class="contenedor contenedor-panel">
        <div class="barra-superior">
            <div>
                <h2 style="text-align:left; margin-bottom:4px;">Panel de <span>Administrador</span></h2>
                <small style="color: var(--texto-secundario);">Hola, <strong><?= htmlspecialchars($_SESSION['nombre']) ?></strong></small>
            </div>
            <div class="barra-acciones">
                <a href="admin.php?nuevo=1" class="btn btn-sm"><i class="fas fa-user-plus"></i> Nuevo Usuario</a>
                <a href="portafolio.php" class="btn btn-verde btn-sm"><i class="fas fa-briefcase"></i> Ir al Portafolio</a>
                <a href="logout.php" class="btn btn-rojo btn-sm"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
            </div>
        </div>

        <?php if ($mensajeExito): ?>
            <div class="exito"><?= htmlspecialchars($mensajeExito) ?></div>
        <?php endif; ?>
        <?php if (isset($_GET['eliminado_ok'])): ?>
            <div class="exito">Usuario eliminado del sistema.</div>
        <?php endif; ?>
        <?php if ($mensajeError): ?>
            <div class="alerta"><?= htmlspecialchars($mensajeError) ?></div>
        <?php endif; ?>

        <!-- FORMULARIO NUEVO USUARIO -->
        <?php if (isset($_GET['nuevo'])): ?>
            <div class="caja-form-admin">
                <h3><i class="fas fa-user-plus"></i> Agregar Nuevo Usuario</h3>
                <form method="POST" action="admin.php">
                    <div class="grid-form">
                        <div>
                            <label>Nombre completo</label>
                            <input type="text" name="nombre" required placeholder="Nombre">
                        </div>
                        <div>
                            <label>Correo</label>
                            <input type="email" name="correo" required placeholder="correo@ejemplo.com">
                        </div>
                        <div>
                            <label>Contraseña</label>
                            <input type="password" name="password" required placeholder="Contraseña">
                        </div>
                        <div>
                            <label>Rol</label>
                            <select name="id_rol">
                                <?php foreach ($roles as $r): ?>
                                    <option value="<?= htmlspecialchars($r['id']) ?>"><?= htmlspecialchars($r['descripcion']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label>Estado inicial</label>
                            <select name="activo">
                                <option value="1">Activo</option>
                                <option value="0">Inactivo</option>
                            </select>
                        </div>
                    </div>
                    <div style="margin-top: 15px; display:flex; gap:10px;">
                        <button type="submit" name="crear_usuario" class="btn-verde btn-sm"><i class="fas fa-save"></i> Guardar</button>
                        <a href="admin.php" class="btn btn-rojo btn-sm">Cancelar</a>
                    </div>
                </form>
            </div>
        <?php endif; ?>

        <!-- FORMULARIO EDITAR USUARIO -->
        <?php if ($usuarioEditar): ?>
            <div class="caja-form-admin">
                <h3><i class="fas fa-user-edit"></i> Editar Usuario: <?= htmlspecialchars($usuarioEditar['correo']) ?></h3>
                <form method="POST" action="admin.php">
                    <input type="hidden" name="id_edit" value="<?= $usuarioEditar['id'] ?>">
                    <div class="grid-form">
                        <div>
                            <label>Nombre completo</label>
                            <input type="text" name="nombre" required value="<?= htmlspecialchars($usuarioEditar['nombre']) ?>">
                        </div>
                        <div>
                            <label>Correo</label>
                            <input type="email" name="correo" required value="<?= htmlspecialchars($usuarioEditar['correo']) ?>">
                        </div>
                        <div>
                            <label>Nueva Contraseña (opcional)</label>
                            <input type="password" name="password" placeholder="Dejar vacío para conservar la actual">
                        </div>
                        <div>
                            <label>Rol</label>
                            <select name="id_rol">
                                <?php foreach ($roles as $r): ?>
                                    <option value="<?= htmlspecialchars($r['id']) ?>" <?= $r['id'] == $usuarioEditar['id_rol'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($r['descripcion']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div style="margin-top: 15px; display:flex; gap:10px;">
                        <button type="submit" name="editar_usuario" class="btn-amarillo btn-sm"><i class="fas fa-save"></i> Actualizar</button>
                        <a href="admin.php" class="btn btn-rojo btn-sm">Cancelar</a>
                    </div>
                </form>
            </div>
        <?php endif; ?>

        <!-- TABLA DE USUARIOS -->
        <div class="tabla-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Rol</th>
                        <th>Contraseña (Hash Bcrypt)</th>
                        <th>Estado</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($listaUsuarios as $u): ?>
                    <tr>
                        <td><?= $u['id'] ?></td>
                        <td><?= htmlspecialchars($u['nombre']) ?></td>
                        <td><?= htmlspecialchars($u['correo']) ?></td>
                        <td><?= htmlspecialchars($u['rol']) ?></td>
                        <td><code style="font-size:11px;"><?= htmlspecialchars(substr($u['password'], 0, 22)) ?>...</code></td>
                        <td>
                            <?php if ($u['id'] == $_SESSION['id']): ?>
                                <span style="color: var(--verde); font-weight:600;">Activo (Tú)</span>
                            <?php else: ?>
                                <?php $esActivo = intval($u['activo']) === 1; ?>
                                <a href="admin.php?toggle_estado=<?= $esActivo ? 0 : 1 ?>&id=<?= $u['id'] ?>" 
                                   class="switch-toggle <?= $esActivo ? 'es-activo' : '' ?>"
                                   title="Clic para cambiar entre Activo e Inactivo">
                                    <span class="switch-pista"><span class="switch-bolita"></span></span>
                                    <span class="switch-texto"><?= $esActivo ? 'Activo' : 'Inactivo' ?></span>
                                </a>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div style="display:flex; gap:6px;">
                                <a href="admin.php?editar=<?= $u['id'] ?>" class="btn btn-amarillo btn-sm">
                                    <i class="fas fa-edit"></i> Editar
                                </a>
                                <?php if ($u['id'] != $_SESSION['id']): ?>
                                    <a href="admin.php?eliminar=<?= $u['id'] ?>" 
                                       class="btn btn-rojo btn-sm" 
                                       onclick="return confirm('¿Eliminar definitivamente a <?= htmlspecialchars($u['correo']) ?>?');">
                                        <i class="fas fa-trash"></i> Eliminar
                                    </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        window.addEventListener("pageshow", function (event) {
            if (event.persisted || (window.performance && window.performance.navigation.type === 2)) {
                window.location.reload();
            }
        });
    </script>
</body>
</html>