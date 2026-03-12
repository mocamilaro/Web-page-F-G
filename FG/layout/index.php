<?php  
require './header.php'; 
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio</title>
</head>
<body>

<!-- <?php if ($cerrado): ?>

        <div style="background-color: #f8d7da; color: #721c24; padding: 10px; margin: 20px auto; max-width: 600px; border: 1px solid #f5c6cb; border-radius: 5px;">
        Has cerrado sesión exitosamente.
        </div>
    <?php endif; ?> -->

    <!-- <section id="banner">
        <div class="contenido-banner">
            <h3><span>F&G Educational Society </span></h3>
            <h2>¡Nuestro compromiso con la alta calidad<br>y actualización académica!</h2>
        </div>

    </section> -->

    <section id="banner" class="banner-carrusel">
        <!-- Slide 1 -->
        <div class="slide active fondo1">
            <h3><span>F&G Educational Society</span></h3>
            <h2>¡Nuestro compromiso con la alta calidad<br>y actualización académica!</h2>
        </div>

        <!-- Slide 2 -->
        <div class="slide fondo2">
            <h3><span>Formación continua</span></h3>
            <h2>Diplomados con certificación<br>nacional e internacional</h2>
        </div>

        <!-- Slide 3 -->
        <div class="slide fondo3">
            <h3><span>Aprende con los mejores</span></h3>
            <h2>Docentes con experiencia clínica<br>y académica</h2>
        </div>

        <!-- Indicadores (puntos) -->
        <div class="dots">
            <span class="dot active" data-slide="0"></span>
            <span class="dot" data-slide="1"></span>
            <span class="dot" data-slide="2"></span>
        </div>
    </section>
    <section id="diplomados">
        <div class="dipl-header">
            <h3>Conoce Nuestros Diplomados</h3>
            <p>Auspiciados por prestigiosas universidades y asociaciones veterinarias de Norteamérica, Latinoamérica y España</p>
            <br>
            <p id="dirigido">Dirigidos a Profesionales y Estudiantes de Medicina Veterinaria</p>
        </div>
        <div>
            <a href="diplomados.php" class="boton-saber-mas-dip">DIPLOMADOS</a>
        </div>
        <br>
        <br>
    </section>
    <section id="auspicios">    
        <div class="auspicios">
            <div>
                <h3>Auspiciadores</h3>
            </div>
            <div class="auspicios-grid">
                <div class="grid-item" id="fossum">
                    <img src="../access/img/auspicios/fossum.png" alt="Diplomado 1">
                </div>
                <div class="grid-item" id="selev">
                    <img src="../access/img/auspicios/selev.png" alt="Diplomado 2">
                </div>  
                <div class="grid-item" id="uzar">
                    <img src="../access/img/auspicios/uzar.png" alt="Diplomado 3">
                </div>
                <div class="grid-item" id="sochiepa">
                    <img src="../access/img/auspicios/sochiepa.png" alt="Diplomado 4">
                </div>
                <div class="grid-item" id="slev">
                    <img src="../access/img/auspicios/slev.png" alt="Diplomado 5">
                </div>
                <div class="grid-item" id="setov">
                    <img src="../access/img/auspicios/setov.png" alt="Diplomado 6">
                </div>
                <div class="grid-item" id="uab">
                    <img src="../access/img/auspicios/uab.png" alt="Diplomado 7">
                </div>
                <div class="grid-item">
                </div>
            </div>
         </div>  
    </section>
    <section class="about-section">
        <div class="container">
            <div class="about-content">
                <div class="about-text">
                    <h2>Sobre Nosotros</h2>
                    <p>
                        Somos una empresa comprometida con la excelencia y la innovación. 
                        Consolidada desde un serio compromiso educativo, basado en el gran objetivo de formación 
                        y capacitación profesional, con un enfoque académico y científico en toda Latinoamérica, 
                        lo que nos ubica como una gran compañía con importantes antecedentes de satisfacción 
                        de nuestros centenares de profesionales y estudiantes que se han capacitado con nosotros, 
                        quienes hoy en día siguen eligiendo nuestras propuestas educativas.
                    </p>
                    <a href="sobrenosotros.php" class="boton-saber-mas-dip">Conoce más</a>
                </div>
                
                <div class="about-visual">
                    <img src="../access/img/team.png" alt="Sobre nosotros" class="about-image">
                </div>
            </div>
        </div>
    </section>   
    <section id="contacto">
        <h4>Escríbenos</h4>
        <form action="contactobd.php" method="post">
            <div class="datos-form">
                <div class="nombre">
                    <input type="text" name="nombre" id="form_name" placeholder="Nombre completo" required>
                </div>
                <div class="email">
                    <input type="email" name="correo" id="email_id" placeholder="Ejemplo@correo.com" required>
                </div>
            </div>
            <div class="mensaje">
                <textarea name="mensaje" id="message" cols="40" rows="5" placeholder="Escribe tu mensaje" required></textarea>
            </div>
            <div>
                <input type="submit" value="Enviar" >
                </div>
        </form>
    </section>

    <script>
    let currentSlide = 0;
    const slides = document.querySelectorAll("#banner .slide");
    const dots = document.querySelectorAll("#banner .dot");

    function showSlide(index) {
      slides.forEach((s, i) => {
        s.classList.toggle("active", i === index);
        dots[i].classList.toggle("active", i === index);
      });
      currentSlide = index;
    }

    // Cambiar slide automáticamente cada 5 segundos
    setInterval(() => {
      showSlide((currentSlide + 1) % slides.length);
    }, 5000);

    // Control manual con los puntos
    dots.forEach(dot => {
      dot.addEventListener("click", () => showSlide(+dot.dataset.slide));
    });
  </script>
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
        window.location.href = "index.php"; // Recarga sin parámetro
      });
    }
  });
</script>

<?php endif; ?>
<?php
require './footer.php';
?>


