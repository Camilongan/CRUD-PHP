<?php

if (!empty($_POST["btnregistrar"])) {
    if (!empty($_POST["nombre"]) and !empty($_POST["apellido"]) and !empty($_POST["cedula"]) and !empty($_POST["fecha"]) and !empty($_POST["email"])) {
        $id = $_POST["id"];
        $nombre = $_POST["nombre"];
        $apellido = $_POST["apellido"];
        $cedula = $_POST["cedula"];
        $fecha = $_POST["fecha"];
        $email = $_POST["email"];
        $sql = $conexion->query("UPDATE personas SET nombre='$nombre',apellido='$apellido',cedula='$cedula',fecha_nacimiento='$fecha',correo_electronico='$email' where id=$id");
        if ($sql == 1) {
            header("Location: index.php");
        } else {
            echo '<div class="alert alert-danger" role="alert">Error al modificar la persona</div>';
        }
    } else {
        echo '<div class="alert alert-warning" role="alert">Campos vacíos</div>';
    }
}
