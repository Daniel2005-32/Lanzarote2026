<?php

    function Validar_fecha($texto){
        
        $patron = "/([0-9]{2})\/([0-9]{2})\/([0-9]{4})/";
        $validacion = " <br> El formato de la fecha $texto no es valido"; 

        if(preg_match($patron, $texto, $coincidencia)){
            $dia = $coincidencia[1];
            $mes = $coincidencia[2];
            $anho = $coincidencia[3];
            
            if ($dia <= 31 && $dia >= 0 && $mes <=12 && $mes >= 0 && $anho >= 0001){
                $validacion = "Es valido";
            }else{
                $validacion = " <br> La fecha {$coincidencia[0]} tiene un formato invalido";
            }
            
            if ($validacion === "Es valido"){
                $validacion = " <br> La fecha es {$coincidencia[0]} y su dia es $dia, el mes es $mes y el año es $anho";
            }else{
                $validacion = "<br> La fecha {$coincidencia[0]} tiene un formato invalido";
            }
        }
        return $validacion;
    }


    $fecha1 = "28/06/2005";
    $fecha2 = "32/10/2025";
    $fecha3 = "01/10/2025";
    $fecha4 = "1/10/2025";

    echo Validar_fecha($fecha1);
    echo Validar_fecha($fecha2);
    echo Validar_fecha($fecha3);
    echo Validar_fecha($fecha4);
?>