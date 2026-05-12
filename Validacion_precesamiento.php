<?php

function Validar_correo($correo){
    $patron = "/^[\w\-\.]+@([\w\-]+\.)+[a-zA-Z]{2,7}$/";
    $validacion = "El correo $correo no es valido";

    if (preg_match($patron, $correo)){
        $validacion = "El correo $correo es valido";
    }else{
        $validacion = "El correo $correo no es valido";
    }
    return $validacion;
    
}

echo Validar_correo("danielsmartin2005@gmail.com");

echo("<br>");

function Validar_telefono($telefono){
    $patron = "/\d{9,15}/";
    $validacion = "El numero de telefono $telefono no es valido";

    if (preg_match($patron, $telefono)){
        $validacion = "El numero de telefono $telefono es valido";
    }else{
        $validacion = "El numero de telefono $telefono no es valido";
    }
    
    return $validacion;
}

echo Validar_telefono(633373834);

echo("<br>");


function Validar_nombre($nombre){
    $patron = "/[^0123456789]+\w{4,19}/";
    $validacion = "El nombre $nombre no es valido";

    if (preg_match($patron, $nombre)){
        $validacion = "El nombre $nombre es valido";
    }else{
        $validacion = "El nombre $nombre no es valido";
    }

    return $validacion;
}

echo Validar_nombre("Daniel_hola");             


?>