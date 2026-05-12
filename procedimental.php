<?php

    $servidor = "localhost";
    $usuario = "Daniel";
    $contraseña = "lanza.pass";
    $base_datos = "gestion_usarios";

    $conexion = mysqli_connect($servidor, $usuario, $contraseña,$base_datos);

    if (!$conexion) {
        die("Conexión fallida: " . mysqli_connect_error());
    }   
    echo "Conexión exitosa";

    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $edad = $_POST['edad'];

    $tabla = "";
    $sql = "INSERT INTO usuarios (nombre, email, edad) VALUES ('$nombre','$email', '$edad')";
    $resultado = $conexion-> query($sql);

    if ($nombre != "" && $email != "" && $edad){
        if (mysqli_query($conexion, $sql)){
            echo "ID: " . $nombre . "Email: " . $email . "Edad " . $edad;
        }else{
            $tabla = "Error en la consulta" . mysqli_error($conexion);
        }
    }

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST">
        <br><label for="idNombre" class="nombres">Nombre:</label>
        <input type="text" name="nombre" id="idNombre">
        <br><label for="idEmail" class="emails">Email:</label>
        <input type="text" name="email" id="idEmail">
        <br><label for="idEdad" class="edades">Edad:</label>
        <input type="text" name="edad" id="idEdad">
        <br><button type="submit">Enviar</button>
    </form>

</body>
</html>


