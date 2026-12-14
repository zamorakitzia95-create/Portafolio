<?php
require_once "DB.php";

// Verificar en tiempo real si el usuario sigue existiendo y activo
if (isset($_SESSION['usuario_id'])) {
    $stmtCheck = $pdo->prepare("SELECT estatus FROM usuarios WHERE id = :id");
    $stmtCheck->execute([':id' => $_SESSION['usuario_id']]);
    $fila = $stmtCheck->fetch(PDO::FETCH_ASSOC);

    if (!$fila) {
        session_unset();
        session_destroy();
        header("Location: index.php?eliminado=1");
        exit();
    }

    if (intval($fila['estatus']) === 0) {
        session_unset();
        session_destroy();
        header("Location: index.php?restringido=1");
        exit();
    }
}

$logueado = isset($_SESSION["usuario_id"]);

$titulo = "Portafolio web - Kitzia Zamora";

$proyectos = require __DIR__ . "/includes/proyectos.php";

// Habilidades técnicas: "nombre" => porcentaje
$habilidades = [
    "HTML" => 70,
    "CSS" => 70,
    "JS" => 80,
    "PHP" => 55,
    "MySQL" => 70,
    "Desarrollo de aplicaciones" => 90,
];

require __DIR__ . "/includes/header.php";
?>

   <main>
     <!-- ========== INICIO ========== -->
     <section class="inicio" id="Inicio">

    <div class="inicio-imagen">
        <img src="Imagenes/k.png" alt="Fotografía de Kitzia">
    </div>

    <div class="inicio-contenido">

        <p class="inicio-etiqueta">Portafolio personal</p>

        <h1>Hola, soy <span>Kitzia</span></h1>

        <h2 class="profesion">Estudiante de Ingeniería en TI e Innovación Digital</h2>
        <p class="frase">“Convierto ideas en aplicaciones que sí se usan.”</p>

        <p class="Inicio-texto">
            Soy estudiante de Ingeniería en Tecnologías de la
            Información e Innovación Digital. Me interesa el
            desarrollo de aplicaciones móviles, web y bases de
            datos. En este espacio comparto mis proyectos,
            actividades y todo lo que voy aprendiendo en el camino.
        </p>

        <div class="inicio-botones">
            <a href="#SobreMi" class="Inicioboton">+ Info</a>
            <a href="Documentos/CV_Kitzia_Zamora.pdf" class="Inicioboton outline" download>CV</a>
        </div>

        <div class="Inicio-redes">
            <a href="https://www.facebook.com/share/1F7XMhftob/" target="_blank" rel="noopener noreferrer">
                <i class="fab fa-facebook"></i> Facebook
            </a>
            <a href="https://www.instagram.com/avi.zam.3004.g.k?exln=NHlxNmdqZDdnM3pw" target="_blank" rel="noopener noreferrer">
                <i class="fab fa-instagram"></i> Instagram
            </a>
            <a href="https://www.tiktok.com/@avizam93" target="_blank" rel="noopener noreferrer">
                <i class="fab fa-tiktok"></i> TikTok
            </a>
        </div>

    </div>
     </section>

   <!-- ========== SOBRE MÍ ========== -->
   <section id="SobreMi" class="SobreMi">
    <div class="SobreMi-inicio">
        <h2>Sobre mí</h2>

        <img src="Imagenes/k.png" alt="Fotografía de Kitzia" class="sobre-foto">

        <p>
            Mi nombre es Kitzia Guadalupe Zamora Ávila, tengo 19 años y nací en el año 2007.
            Crecí en un pueblo llamado Francisco R. Serrano con mis padres, quienes tuvieron
            6 hijos, de los cuales soy la mayor. Estudio en la comunidad de Leopoldo Sánchez
            Celis en las instalaciones de la Universidad Politécnica del Valle del Évora,
            cursando la carrera de Ingeniería en Tecnologías de la Información e Innovación
            Digital. Actualmente me encuentro en mi cuarto cuatrimestre, enfocada en el
            desarrollo de software y soluciones tecnológicas.
        </p>

        <div class="sobre-cols">
            <div class="card-box">
                <h3>Formación académica</h3>
                <ul class="datos-lista">
                    <li><strong>Ingeniería en Tecnologías de la Información e Innovación Digital</strong><br>Universidad Politécnica del Valle del Évora (en curso, 4.º cuatrimestre)</li>
                    <li><strong>Bachillerato</strong><br>Educación Media Superior concluida (2022 - 2025)</li>
                </ul>
            </div>

            <div class="card-box">
                <h3>Experiencia</h3>
                <ul class="datos-lista">
                    <li><strong>Proyectos académicos</strong><br>App móvil “Empijamas” (Android Studio, Kotlin), portafolio web con PHP y MySQL.</li>
                    <li><strong>Desarrollo escolar</strong><br>Diseño de interfaces responsivas, gestión de bases de datos relacionales y aplicaciones móviles.</li>
                </ul>
            </div>

            <div class="card-box">
                <h3>Datos personales</h3>
                <ul class="datos-lista">
                    <li><i class="fa-solid fa-user"></i> Kitzia Guadalupe Zamora Ávila</li>
                    <li><i class="fa-solid fa-cake-candles"></i> 19 años</li>
                    <li><i class="fa-solid fa-location-dot"></i> Leopoldo Sánchez Celis</li>
                    <li><i class="fa-solid fa-envelope"></i> zamorakitzia54@gmail.com</li>
                    <li><i class="fa-solid fa-phone"></i> 669 251 7997</li>
                </ul>
            </div>
        </div>
    </div>
   </section>

   <!-- ========== PROYECTOS ========== -->
   <section id="Actividades" class="Actividades">
    <h2>Proyectos</h2>
    <div class="tarjetas">
        <?php foreach ($proyectos as $id => $p): ?>
        <div class="tarjeta">
            <img src="<?= htmlspecialchars($p["img"]) ?>" alt="<?= htmlspecialchars($p["titulo"]) ?>">
            <h3><?= htmlspecialchars($p["titulo"]) ?></h3>
            <p><?= htmlspecialchars($p["desc"]) ?></p>

            <div class="tarjeta-acciones">
                <a href="visor.php?id=<?= urlencode($id) ?>" class="btn-descargar">
                    <i class="fa-solid fa-eye"></i> Ver
                </a>

                <?php if ($logueado): ?>
                    <a href="descargar.php?id=<?= urlencode($id) ?>" class="btn-descargar">
                        <i class="fa-solid fa-download"></i> Descargar
                    </a>
                <?php else: ?>
                    <a href="index.php" class="btn-descargar deshabilitado" title="Inicia sesión para descargar">
                        <i class="fa-solid fa-lock"></i> Descargar
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
   </section>

   <!-- ========== HABILIDADES ========== -->
   <section id="Habilidades" class="Habilidades">
    <h2>Habilidades</h2>

    <div class="habilidades-grid">

        <div class="card-box">
            <h3>Habilidades técnicas</h3>
            <?php foreach ($habilidades as $nombre => $nivel): ?>
            <div class="skill">
                <div class="skill-header"><span><?= htmlspecialchars($nombre) ?></span><span><?= $nivel ?>%</span></div>
                <div class="barra" role="progressbar" aria-valuenow="<?= $nivel ?>" aria-valuemin="0" aria-valuemax="100" aria-label="<?= htmlspecialchars($nombre) ?> <?= $nivel ?> por ciento">
                    <div class="relleno" style="width:<?= $nivel ?>%;"></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="card-box">
            <h3>Habilidades blandas</h3>
            <ul class="blandas">
                <li><i class="fa-solid fa-comments"></i> Comunicación efectiva</li>
                <li><i class="fa-solid fa-lightbulb"></i> Resolución de problemas</li>
                <li><i class="fa-solid fa-people-group"></i> Trabajo en equipo</li>
                <li><i class="fa-solid fa-flag"></i> Liderazgo en proyectos</li>
                <li><i class="fa-solid fa-brain"></i> Pensamiento crítico</li>
            </ul>
        </div>

    </div>
   </section>

   <!-- ========== CONTACTO ========== -->
   <section id="contacto" class="contacto">
    <h2>Contacto</h2>

    <div class="contacto-grid">

      <div class="card-box">
        <h3>Datos de contacto</h3>

        <ul class="datos">
          <li>
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
            <span>Avenida Agustina Ramírez, Leopoldo Sánchez Celis</span>
          </li>
          <li>
            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
            <a href="mailto:zamorakitzia54@gmail.com">zamorakitzia54@gmail.com</a>
          </li>
          <li>
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg>
            <span><a href="tel:+526692517997">669 251 7997</a> / <a href="tel:+526971167200">697 116 7200</a></span>
          </li>
        </ul>

        <h3>Redes sociales</h3>
        <div class="redes">
          <a href="https://facebook.com/" target="_blank" rel="noopener" aria-label="Facebook">
            <svg viewBox="0 0 24 24"><path d="M14 8h3V4h-3a4 4 0 0 0-4 4v2H7v4h3v7h4v-7h3l1-4h-4V8z"/></svg>
          </a>
          <a href="https://instagram.com/" target="_blank" rel="noopener" aria-label="Instagram">
            <svg viewBox="0 0 24 24"><rect x="4" y="4" width="16" height="16" rx="5"/><circle cx="12" cy="12" r="3.5"/><circle cx="17" cy="7" r=".6"/></svg>
          </a>
          <a href="https://github.com/" target="_blank" rel="noopener" aria-label="GitHub">
            <svg viewBox="0 0 24 24"><path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"/></svg>
          </a>
        </div>
      </div>

      <form id="formContacto" action="enviar.php" method="POST" class="card-box form" novalidate>
        <h3>Envíame un mensaje</h3>

        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre" required autocomplete="name">

        <label for="email">Email</label>
        <input type="email" id="email" name="email" required autocomplete="email">

        <label for="asunto">Asunto</label>
        <input type="text" id="asunto" name="asunto" required>

        <label for="mensaje">Mensaje</label>
        <textarea id="mensaje" name="mensaje" rows="5" required></textarea>

        <input type="text" name="_honey" class="oculto" tabindex="-1" autocomplete="off">

        <button type="submit" class="btn">Enviar</button>
        <p id="estado" class="estado" role="status" aria-live="polite"></p>
      </form>

    </div>
   </section>
   </main>

  <script>
    // Animar barras al aparecer la sección
    const seccionHabilidades = document.getElementById("Habilidades");
    const observador = new IntersectionObserver((entradas) => {
      entradas.forEach((e) => {
        if (e.isIntersecting) {
          seccionHabilidades.classList.add("visible");
          observador.disconnect();
        }
      });
    }, { threshold: 0.3 });
    observador.observe(seccionHabilidades);

    // Envío del formulario mediante PHPMailer (SMTP) en enviar.php
    const form = document.getElementById("formContacto");
    const estado = document.getElementById("estado");
    const boton = form.querySelector("button[type='submit']");

    function mostrar(texto, tipo) {
      estado.textContent = texto;
      estado.className = "estado " + tipo;
    }

    form.addEventListener("submit", async (e) => {
      e.preventDefault();

      let valido = true;
      form.querySelectorAll("[required]").forEach((campo) => {
        const vacio = !campo.value.trim() || !campo.checkValidity();
        campo.classList.toggle("invalido", vacio);
        if (vacio) valido = false;
      });
      if (!valido) {
        mostrar("Revisa los campos marcados en rojo.", "error");
        return;
      }

      if (form._honey.value) return;

      boton.disabled = true;
      mostrar("Enviando...", "");

      try {
        const datosFormulario = new FormData(form);
        const respuesta = await fetch("enviar.php", {
          method: "POST",
          body: datosFormulario
        });

        const resultado = await respuesta.json();

        if (!respuesta.ok || !resultado.ok) {
          throw new Error(resultado.mensaje || "Error al enviar");
        }

        mostrar(resultado.mensaje || "Mensaje enviado. Gracias por escribir.", "ok");
        form.reset();
      } catch (err) {
        mostrar("No se pudo enviar. Inténtalo de nuevo en unos minutos.", "error");
      } finally {
        boton.disabled = false;
      }
    });

    form.addEventListener("input", (e) => e.target.classList.remove("invalido"));
  </script>

<?php require __DIR__ . "/includes/footer.php"; ?>