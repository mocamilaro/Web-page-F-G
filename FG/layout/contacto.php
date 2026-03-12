<?php include 'header.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../access/style/style_contacto.css">
    <title>Contacto</title>
</head>
<body>
<section id="contacto-banner">
        <h3>Contacta nuestro equipo</h3>
        <h2>Estamos aquí para ayudarte</h2>
</section>
<section id="contacto-pag">
    <div class="contenedor-cont">
      <div class="cont">
            <h3>Datos de contacto</h3>
            <p>¿Tienes dudas sobre nuestros cursos, inscripciones o necesitas más información? Estamos aquí para ayudarte a avanzar en tu formación profesional como médico veterinario.</p>
            <br>
            <p>Puedes comunicarte con nosotros a través del formulario o utilizando los datos de contacto que encontrarás abajo. Nuestro equipo te responderá a la brevedad.</p>
            <br>
            <ul>
                <li>
                  <img src="../access/img/logos/wa.png">&nbsp;
                  <a href="https://wa.me/message/5CXC7KDNNWXPF1" target="_blank" class="boton-info">
                    <p>Dirección de Ofertas académicas, Inscripciones, Registro y Control: +57 (315) 161 6104</p>
                  </a>
                </li>
                <li>
                  <img src="../access/img/logos/wa.png">&nbsp;
                  <a href="https://wa.me/message/T04P7TSSPXPBE1" target="_blank" class="boton-info">
                    <p>Dirección Administrativa y Ejecutiva: +57 (313) 452 9391</p>
                  </a>
                </li>
                <li>
                  <img src="../access/img/logos/wa.png">&nbsp;
                  <a href="https://wa.me/message/3YKY4FGS3RZYN1" target="_blank" class="boton-info">
                    <p>Dirección Académica y Científica: +57 (313) 454 3792</p>
                  </a>
                </li>
                <li>
                  <img src="../access/img/logos/correo.png">&nbsp;
                  <a href="mailto:fygconferencias@gmail.com" target="_blank" class="boton-info">
                    <p>fygconferencias@gmail.com</p>
                  </a>
                </li>
            </ul>
            <br>
        </div>
        <div class="contacto-form">
          <form id="formularioContacto" action="contactobd.php" method="post">
            <div>
                <h6>Escríbenos</h6>
                <br>
                <div>
                <div class="datos-form">
                  <div class="nombre">
                      <input type="text" name="nombre" id="form_name" placeholder="Nombre completo" required>
                  </div>
                  <div class="email">
                      <input type="email" name="correo" id="email_id" placeholder="ejemplo@correo.com" required>
                  </div>
                </div>
                <div class="mensaje">
                    <textarea name="mensaje" id="message" cols="20" rows="5" placeholder="Escribe tu mensaje" required></textarea>
                </div>
                <div id="selec">
                  <select name="motivo" required>
                    <option value="0">Seleccione...</option>
                    <option value="1">Queja</option>
                    <option value="2">Reclamo</option>
                    <option value="3">Felicitación</option>
                    <option value="4">Otro</option>
                  </select>
            </div>
            <br>
            <div>
                <input type="submit" value="Enviar">
            </div>
            </div>
          </form>
        </div>
        <br>
        <br>
    <div>  
 </section>
 <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

<?php if (isset($_GET['enviado']) && $_GET['enviado'] == 1): ?>
<div id="modal" style="display: flex; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
    background-color: rgba(0, 0, 0, 0.5); align-items: center; justify-content: center; z-index: 1000;">
  <div style="background-color: white; padding: 20px; border-radius: 10px;">
    <h2 style="font-family: 'Quicksand', sans-serif; font-size: 30px; color: #1F67A6;">¡Mensaje enviado con éxito!</h2>
    <br>
    <button id="cerrarModal" style="font-family: 'Nunito', sans-serif; font-weight: 400; font-size: 14px;
        padding: 10px; background-color: #7EBFB3; color: white; border: none; border-radius: 5px;">Aceptar
    </button>
  </div>
</div>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    const boton = document.getElementById("cerrarModal");
    if (boton) {
      boton.addEventListener("click", function () {
        window.location.href = "contacto.php"; // Recarga sin parámetro
      });
    }
  });
</script>
<?php endif; ?>
<?php include 'footer.php'; ?>


