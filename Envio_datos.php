<?php

    $nombre = $_POST['nombre'];
    if (isset($nombre) == strlen($nombre)>=5){
        echo "¡Hola $nombre!";
    }else{
        echo "El nombre tiene que tener cinco caracteres o más";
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
    <form action="./Envio_datos.php" method="post">
        <label>Nombre: <input type="text" name='nombre'></label><br>
        <button type="submit">Enviar por POST</button>
    </form>
</body>
</html>

