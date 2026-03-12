<?php  
session_start();
$cerrado = false;
if (isset($_GET['logout']) && $_GET['logout'] == '1') {
    $cerrado = true;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/vnd.icon" href="../access/img/FGLogo.ico">
    <link rel="stylesheet" href="../access/style/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Quicksand:wght@300..700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="sub-header">
        <div id="tel">
            <p>💬+57 3151616104</p>    
        </div>
        <!-- <div id="sesion">
            <?php if (isset($_SESSION['usuario_nombre'])): ?>
                    <p style="margin-top: 0px; font-family: 'Nunito', sans-serif; color: white">👋 Hola, <strong><?= htmlspecialchars($_SESSION['usuario_nombre']) ?></strong></p>
                    <a href="perfil.php">Ir a mi perfil</a>
                <?php else: ?>
                <a href="login.php">Iniciar sesión</a>
                <a href="registro.php">Registrarse</a>  
            <?php endif; ?> 
        </div>    -->
    </div>
    <header class="header">   
    <img src="../access/img/FGLogo.jpg" alt="Logo F&G"> 
    <input type="checkbox" id="check">
    <label for="check" class="mostrar-menu">&#8801</label>
        <nav class="menu">
                <a href="index.php">Inicio</a>
                <a href="sobrenosotros.php">Sobre nosotros</a>
                <a href="diplomados.php">Diplomados</a>
                <a href="contacto.php">Contacto</a>
                <label for="check" class="esconder-menu">&#215</label>
        </nav>
</header>
</body>

</html>
