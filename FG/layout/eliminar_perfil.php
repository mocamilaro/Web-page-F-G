<?php
session_start();
include 'conexion.php';

if (isset($_POST['eliminar'])) {
    // Verifica que el usuario esté autenticado
    if (!isset($_SESSION['usuario_id'])) {
        echo "Usuario no autenticado.";
        exit;
    }

    $user_id = $_SESSION['usuario_id'];

    // Prepara y ejecuta la eliminación
    $stmt = $conn->prepare("DELETE FROM Usuarios WHERE Id_usuario = ?");
    $stmt->bind_param("i", $user_id);

    if ($stmt->execute()) {
        // Cierra la sesión y redirige con parámetro para mostrar el modal
        session_unset();
        session_destroy();
        header("Location: perfil.php?enviado=1");
        exit();
    } else {
        echo "Error al eliminar la cuenta: " . $stmt->error;
        exit();
    }
} else {
    // Si no llegó por POST, redirige al perfil
    header("Location: perfil.php");
    exit();
}

