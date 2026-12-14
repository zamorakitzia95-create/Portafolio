<?php
require_once "DB.php";

$proyectos = require __DIR__ . "/includes/proyectos.php";
$id = $_GET["id"] ?? "";

// Solo proyectos que existan en la lista (evita accesos indebidos)
if (!isset($proyectos[$id]) || !is_file(__DIR__ . "/Archivos/" . $proyectos[$id]["archivo"])) {
    header("Location: portafolio.php");
    exit();
}

$titulo  = $proyectos[$id]["titulo"];
$logueado = isset($_SESSION["usuario_id"]);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vista previa - <?= htmlspecialchars($titulo) ?></title>
    <link rel="stylesheet" href="estilos.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            display: flex;
            flex-direction: column;
            height: 100vh;
            padding: 0;
            margin: 0;
            overflow: hidden;
        }
        .barra-visor {
            background: var(--bg-tarjeta);
            border-bottom: 1px solid var(--borde);
            padding: 12px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            width: 100%;
        }
        .visor-contenedor {
            flex: 1;
            width: 100%;
            background: #0b1120;
            position: relative;
        }
        iframe {
            width: 100%;
            height: 100%;
            border: none;
        }
    </style>
</head>
<body oncontextmenu="return false;">

    <div class="barra-visor">
        <div>
            <strong><i class="fas fa-file-pdf" style="color: var(--acento);"></i> Vista previa:</strong>
            <span><?= htmlspecialchars($titulo) ?></span>
        </div>
        <div style="display: flex; gap: 10px; align-items: center;">
            <?php if ($logueado): ?>
                <a href="descargar.php?id=<?= urlencode($id) ?>" class="btn btn-verde btn-sm">
                    <i class="fas fa-download"></i> Descargar PDF
                </a>
            <?php else: ?>
                <span style="font-size: 12px; color: var(--texto-secundario);">
                    <i class="fas fa-lock"></i> Inicia sesión para descargar
                </span>
            <?php endif; ?>
            <a href="portafolio.php#Actividades" class="btn btn-rojo btn-sm">
                <i class="fas fa-arrow-left"></i> Volver al Portafolio
            </a>
        </div>
    </div>

    <div class="visor-contenedor">
        <!-- #toolbar=0&navpanes=0 oculta la barra de descarga e impresión del visor PDF -->
        <iframe src="descargar.php?id=<?= urlencode($id) ?>&modo=ver#toolbar=0&navpanes=0&scrollbar=1"></iframe>
    </div>

    <script>
        // Bloquear atajos de teclado comunes para guardar o imprimir (Ctrl+S, Ctrl+P)
        document.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && (e.key.toLowerCase() === 's' || e.key.toLowerCase() === 'p')) {
                e.preventDefault();
            }
        });
    </script>
</body>
</html>
