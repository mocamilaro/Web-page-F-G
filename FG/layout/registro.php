<?php
session_start();
include 'header.php';
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/vnd.icon" href="../access/img/FGLogo.ico">
    <title>Registrarse</title>
    <link rel="stylesheet" href="../access/style/style_login.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Quicksand:wght@300..700&display=swap" rel="stylesheet">
</head>
<body>

    <div class="contenido-principal">
        <div class="cont1">
            <img src="../access/img/FGLogo.jpg" alt="F&G Educational Society">
            <br>
            <br>
            <h2>Registrarse</h2>
        </div>

        <?php if (isset($_SESSION['registro_error'])): ?>
            <div class="fail">
                <?= $_SESSION['registro_error']; unset($_SESSION['registro_error']); ?>
            </div>
        <?php endif; ?>

        <div class="formulario_registro">
            <form action="procesar_regis.php" method="POST">
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" required>

                <label for="apellido">Apellido:</label>
                <input type="text" id="apellido" name="apellido" required>

                <label for="correo">Correo electrónico:</label>
                <input type="email" id="correo" name="correo" required>

                <label for="contraseña">Contraseña:</label>
                <input type="password" id="contraseña" name="contraseña" required>

                <label for="tipo_id">Tipo de documento de identidad:</label>
                <select id="selec" name="tipo_id" required>
                    <option value="0">Seleccione...</option>
                    <option value="Cedula">Cédula</option>
                    <option value="TI">Tarjeta de identidad</option>
                    <option value="Pasaporte">Pasaporte</option>
                    <option value="Otro">Otro</option>
                </select>

                <label for="num_identidad">Número de identidad:</label>
                <input type="text" id="num_identidad" name="num_identidad" required>

                <label for="tel">Telefono:</label>
                <input type="text" id="tel" name="tel" required>

                <label for="num_tarjeta">Si es profesional, número de tarjeta profesional:</label>
                <input type="text" id="num_tarjeta" name="num_tarjeta">
                
                <label for="tipo_us">¿Pertenece a alguna de estas instituciones?</label>
                <select id="selec" name="tipo_us" required>
                    <option value="0">Seleccione...</option>
                    <option value="AUB">Universidad Andrés Bello de Chile</option>
                    <option value="Uzar">Universidad de Zaragoza de España</option>
                    <option value="SETOV">SETOV</option>
                    <option value="SELEV">SELEV</option>
                    <option value="SOCHIEPA">SOCHIEPA</option>
                    <option value="SLEV">SLEV</option>
                    <option value="Ninguna">Ninguna</option>
                </select>

                <label for="direccion">Dirección:</label>
                <input type="text" id="direccion" name="direccion" required>

                <label for="ciudad">Ciudad:</label>
                <input type="text" id="ciudad" name="ciudad" required>

                <label for="pais">País:</label>
                <input type="text" id="pais" name="pais" required>

                <button type="submit" id="button">
                    Registrarse
                </button>
            </form>
        </div>
    </div>
</body> 

<?php if (isset($_GET['enviado']) && $_GET['enviado'] == 1): ?>
<div id="modal" style="display: flex; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
    background-color: rgba(0, 0, 0, 0.5); align-items: center; justify-content: center; z-index: 1000;">
  <div style="background-color: white; padding: 20px; border-radius: 10px;">
    <h2 style="font-family: 'Quicksand', sans-serif; font-size: 30px; color: #1F67A6;">¡Usted se ha registrado con éxito!</h2>
    <br>
    <button id="cerrarModal" style="font-family: 'Nunito', sans-serif; font-weight: 400; font-size: 14px;
        padding: 10px; background-color: #7EBFB3; color: white; border: none; border-radius: 5px;">Inciar sesión
    </button>
  </div>
</div>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    const boton = document.getElementById("cerrarModal");
    if (boton) {
      boton.addEventListener("click", function () {
        window.location.href = "login.php"; // Recarga sin parámetro
      });
    }
  });
</script>
<?php endif; ?>

