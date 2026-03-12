<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario_id = $_SESSION['usuario_id'];
    $actual = $_POST['actual'];
    $nueva = password_hash($_POST['nueva'], PASSWORD_DEFAULT);

    $sql = "SELECT Pswd FROM Usuarios WHERE Id_usuario = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $usuario_id);
    $stmt->execute();
    $resultado = $stmt->get_result();
    $usuario = $resultado->fetch_assoc();

    if ($usuario && password_verify($actual, $usuario['Pswd'])) {
        $sql = "UPDATE Usuarios SET Pswd = ? WHERE Id_usuario = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $nueva, $usuario_id);
        $stmt->execute();

        $_SESSION['mensaje_exito'] = "¡Tu contraseña ha sido actualizada exitosamente!";
        header("Location: perfil.php");
        exit();
    } else {
        $_SESSION['mensaje_error'] = "La contraseña actual es incorrecta.";
        header("Location: perfil.php");
        exit();
    }
} else {
    header("Location: perfil.php");
    exit();
}
?>
