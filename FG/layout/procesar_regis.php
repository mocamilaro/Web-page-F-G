<?php
session_start();
include 'conexion.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$correo = $_POST['correo'];
$contraseña = password_hash($_POST['contraseña'], PASSWORD_DEFAULT);
$tipo_id = $_POST['tipo_id'];
$num_identidad = $_POST['num_identidad'];
$tel = $_POST['tel'];
$num_tarjeta = $_POST['num_tarjeta'];
$tipo_us = $_POST['tipo_us'];
$direccion = $_POST['direccion'];
$ciudad = $_POST['ciudad'];
$pais = $_POST['pais'];

$verificar = $conn->prepare("SELECT Id_usuario FROM Usuarios WHERE Num_identidad = ?");
$verificar->bind_param("s", $num_identidad);
$verificar->execute();
$verificar->store_result();

if ($verificar->num_rows > 0) {
    $_SESSION['registro_error'] = "El número de documento de identidad ya está registrado.";
    header("Location: registro.php");
    exit();
}

$verificar->close();

$sql = "INSERT INTO Usuarios (Nombre, Apellido, Correo, Pswd, Tipo_identidad, Num_identidad, Telefono, Num_tarjeta_prof, Tipo, Direccion, Ciudad, Pais) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssssssssss", $nombre, $apellido, $correo, $contraseña, $tipo_id, $num_identidad, $tel, $num_tarjeta, $tipo_us, $direccion, $ciudad, $pais);

if ($stmt->execute()) {
    $stmt->close();
    header("Location: registro.php?enviado=1");
    exit();
} else {
    echo "Error al insertar: " . $stmt->error;
}

$conn->close();
?>
