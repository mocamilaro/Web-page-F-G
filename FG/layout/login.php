<?php include 'header.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/vnd.icon" href="../access/img/FGLogo.ico">
    <title>Iniciar sesión</title>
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
            <h2>Iniciar sesión</h2>
        </div>    

        <?php session_start(); if (isset($_SESSION['login_error'])): ?>
            <div class="fail">
                <?= $_SESSION['login_error']; unset($_SESSION['login_error']); ?>
            </div>
        <?php endif; ?>

        <div class="formulario_login">
            <form action="procesar_login.php" method="POST">
                <label for="correo">Correo electrónico:</label>
                <input type="email" id="correo" name="correo" placeholder="ejemplo@correo.com" required>

                <label for="contraseña">Contraseña:</label>
                <input type="password" id="contraseña" name="contraseña" placeholder="contraseña" required>

                <button type="submit" id="button">
                    Entrar
                </button>

                <!-- <p id="olvido_con">
                    <a href="#">¿Olvidaste tu contraseña?</a>
                </p> -->
            </form>
        </div>
    </div>
</body>    


