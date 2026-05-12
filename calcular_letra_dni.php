<?php

    $numeros = trim("78826581");

    if (strlen($numeros) !==8 || !ctype_digit($numeros)){

        echo "Entrada invalida: deben ser 8 digitos";
        exit;
    }

    $letras = "TRWAGMYFPDXBNJZSQVHLCKE";

    $letras = strtoupper($letras);

    $letra_dni = $letras[$numeros%23];

    $dni = ($numeros . $letra_dni); 

    printf("El DNI es {$dni}")


?>