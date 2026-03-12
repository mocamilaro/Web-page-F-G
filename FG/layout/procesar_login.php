<?php
session_start();
include 'conexion.php';

$correo = $_POST['correo'];
$contraseña = $_POST['contraseña'];

$sql = "SELECT Id_usuario, Nombre, Pswd FROM Usuarios WHERE Correo = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $correo);
$stmt->execute();
$result = $stmt->get_result();

if ($user = $result->fetch_assoc()) {
    if (password_verify($contraseña, $user['Pswd'])) {
        $_SESSION['usuario_id'] = $user['Id_usuario'];
        $_SESSION['usuario_nombre'] = $user['Nombre'];
        header("Location: index.php");
        exit();
    } else {
        $_SESSION['login_error'] = "Contraseña incorrecta.";
        header("Location: login.php");
        exit();
    }
} else {
    $_SESSION['login_error'] = "Correo no encontrado.";
    header("Location: login.php");
    exit();
}
?>
