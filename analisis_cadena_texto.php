<?php

    $texto = "Programar en PHP es divertido";

    $texto = trim(($texto));

    $caracteres =  strlen($texto);

    $palabras =  str_word_count(($texto));


    $primera_letra = strtoupper(substr($texto, 0, 1));

    $ultima_letra = strtoupper(substr($texto, -1));

    $invertido = strrev($texto);

    printf("Número de caracteres: {$caracteres} <br>");
    printf("Número de palabras: {$palabras} <br>");
    printf("Primera letra: {$primera_letra} <br>");
    printf("Última letra {$ultima_letra} <br>");
    printf("Cadena invertida: {$invertido} <br>");


?>