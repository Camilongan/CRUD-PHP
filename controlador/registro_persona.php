<?php
if (!empty($_POST["btnregistrar"])) {
    if (!empty($_POST["nombre"]) and !empty($_POST["apellido"]) and !empty($_POST["cedula"]) and !empty($_POST["fecha"]) and !empty($_POST["email"])) {

        $nombre = $_POST["nombre"];
        $apellido = $_POST["apellido"];
        $cedula = $_POST["cedula"];
        $fecha = $_POST["fecha"];
        $email = $_POST["email"];

        $sql = $conexion->query("INSERT INTO personas (nombre,apellido,cedula,fecha_nacimiento,correo_electronico) VALUES ('$nombre','$apellido','$cedula','$fecha','$email')");
        if ($sql == 1) {
            echo '<div class="alert alert-success" role="alert">Persona registrada correctamente</div>';
        } else {
            echo '<div class="alert alert-danger" role="alert">Error al registrar la persona</div>';
        }
    } else {
        echo '<div class="alert alert-warning" role="alert">Alguno de los campos está vacío</div>';
    }
}
