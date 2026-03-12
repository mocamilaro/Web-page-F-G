<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['usuario_id']) && (!isset($_GET['enviado']) || $_GET['enviado'] != 1)) {
    header("Location: login.php");
    exit();
}

$usuario_id = $_SESSION['usuario_id'];
$sql = "SELECT Nombre, Apellido, Correo, Tipo_identidad, Num_identidad, Telefono, Num_tarjeta_prof, Tipo, Direccion, Ciudad, Pais  FROM Usuarios WHERE Id_usuario = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$resultado = $stmt->get_result();
$usuario = $resultado->fetch_assoc();
?>

<?php include 'header.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/vnd.icon" href="../access/img/FGLogo.ico">
    <title>Perfil</title>
    <link rel="stylesheet" href="../access/style/style_perfil.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Quicksand:wght@300..700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="perfil">
        <div class="cont1">
            <img src="../access/img/FGLogo.jpg" alt="F&G Educational Society">
            <br>
            <br>
            <h2>Perfil de usuario</h2>
        </div>

        <?php if (isset($_SESSION['mensaje_exito'])): ?>
            <div class="exito">
                <?= $_SESSION['mensaje_exito']; unset($_SESSION['mensaje_exito']); ?>
            </div>
        <?php endif; ?>

        <h3>Datos personales</h3>
        <br>

        <p><strong>Nombre:</strong> <?= htmlspecialchars($usuario['Nombre']) ?></p>
        <p><strong>Apellido:</strong> <?= htmlspecialchars($usuario['Apellido']) ?></p>
        <p><strong>Documento de identidad:</strong> <?= htmlspecialchars($usuario['Tipo_identidad']) ?> &nbsp; <?= htmlspecialchars($usuario['Num_identidad']) ?></p>
        <p><strong>Telefono:</strong> <?= htmlspecialchars($usuario['Telefono']) ?></p>
        <p><strong>Número de tarjeta profesional:</strong> <?= htmlspecialchars($usuario['Num_tarjeta_prof']) ?></p>
        <p><strong>Institución:</strong> <?= htmlspecialchars($usuario['Tipo']) ?></p>
        <p><strong>Dirección:</strong> <?= htmlspecialchars($usuario['Direccion']) ?></p>
        <p><strong>Ciudad:</strong> <?= htmlspecialchars($usuario['Ciudad']) ?></p>
        <p><strong>Pais:</strong> <?= htmlspecialchars($usuario['Pais']) ?></p>

        <details>
        <summary>Cambiar contraseña</summary>
            <?php if (isset($_SESSION['mensaje_error'])): ?>
                <div class="fail">
                    <?= $_SESSION['mensaje_error']; unset($_SESSION['mensaje_error']); ?>
                </div>
            <?php endif; ?>
            <div class="cambiar_con">
                <form action="cambiar_contra.php" method="POST">
                    <label for="actual">Contraseña actual:</label>
                    <input type="password" name="actual" id="actual" required>

                    <label for="nueva">Nueva contraseña:</label>
                    <input type="password" name="nueva" id="nueva" required>

                    <button type="submit" id="button">Actualizar</button>
                </form>
            </div>
        </details>
        <div class="eliminar_p">
        <h3>Eliminar tu cuenta</h3>
        <p>¿Estás seguro de que deseas eliminar tu cuenta? Esta acción es irreversible.</p>
        <br>
        <form action="eliminar_perfil.php" method="POST">
            <button type="submit" name="eliminar" id="button" style="color: red;">Eliminar cuenta</button>
        </form>
        </div>
        <div class="cerrar_s">
            <a href="cerrar_sesion.php">Cerrar sesión</a>
        </div>
    </div>

    <?php if (isset($_GET['enviado']) && $_GET['enviado'] == 1): ?>
<div id="modal" style="display: flex; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
    background-color: rgba(0, 0, 0, 0.5); align-items: center; justify-content: center; z-index: 1000;">
  <div style="background-color: white; padding: 20px; border-radius: 10px;">
    <h2 style="font-family: 'Quicksand', sans-serif; font-size: 30px; color: #1F67A6;">¡Se ha eliminado su cuenta correctamente!</h2>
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
