<?php

    $texto = "¡Programar en PHP es divertidísimo, Ñandú!";
    $k = 7;

    $alfabeto = "ABCDEFGHIJKLMNÑOPQRSTUVWXYZabcdefghijklmnñopqrstuvwxyz";

    $vocales_a_remplazar = "ÁÉÍÓÚáéíóú";
    $vocales_remplazadas = "AEIOUaeiou";

    $cambio = strtr($texto, $vocales_a_remplazar, $vocales_remplazadas);

    printf("{$texto} <br>");
    printf("{$cambio} <br>");

    echo strpos($alfabeto, $texto)

    

?>