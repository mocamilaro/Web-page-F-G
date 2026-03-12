<?php

include_once 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = mysqli_real_escape_string($conn, $_POST['nombre']);
    $correo = mysqli_real_escape_string($conn, $_POST['correo']);
    $mensaje = mysqli_real_escape_string($conn, $_POST['mensaje']);
    $motivo = intval($_POST['motivo']);

    // Consulta SQL para insertar los datos
    $sql = "INSERT INTO Contactos (Nombre, Correo, Mensaje, Motivo) VALUES ('$nombre', '$correo', '$mensaje', '$motivo')";

    if (mysqli_query($conn, $sql)) {

        if ($motivo == null){
            header("Location: index.php?enviado=1");
        }else{
            header("Location: contacto.php?enviado=1");
        }    
        exit;
    } else {
        echo "Error al insertar.";
    }

}
mysqli_close($conn);

?>
