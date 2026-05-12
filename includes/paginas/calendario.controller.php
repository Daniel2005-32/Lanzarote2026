<?php

class CalendarioController
{

    static function pintar()
    {
        return self::pintar_calendario(1);
    }

    static function pintar_calendario($id_curso)
    {
        $query = new Query("
            SELECT 
                h.dia                              AS dia,
                h.hora_inicio                      AS hora_inicio,
                h.hora_fin                         AS hora_fin,
                m.nombre                           AS nombre_modulo,
                m.siglas                           AS siglas_modulo,
                m.color                            AS color_modulo,
                CONCAT(u.nombre, ' ', u.apellidos) AS nombre_profesor,
                c.curso_numero,
                c.nombre_grado,
                c.letra
            FROM 
                horarios h
                JOIN modulos m ON h.id_modulo = m.id
                JOIN usuarios u ON h.id_profesor = u.id
                JOIN cursos c ON m.curso_asignado = c.id
            WHERE c.id = '{$id_curso}'
            ORDER BY 
                h.dia, h.hora_inicio;
        ");

        $calendario = [];
        while ($registro = $query->recuperar())
        {
            $calendario[substr($registro['hora_inicio'],0,5).'-'.substr($registro['hora_fin'],0,5)][$registro['dia']] = $registro;
        }


        $get_cal = function($hora, $dia, $prop) use ($calendario) {
            return $calendario[$hora][$dia][$prop] ?? '';
        };

        $franjas = [
            '08:00-08:55',
            '08:55-09:50',
            '09:50-10:45',
            '10:45-11:15', // RECREO
            '11:15-12:10',
            '12:10-13:05',
            '13:05-14:00'
        ];

        $dias = ['L', 'M', 'X', 'J', 'V'];
        $dias_nombres = ['L' => 'Lunes', 'M' => 'Martes', 'X' => 'Miércoles', 'J' => 'Jueves', 'V' => 'Viernes'];

        $html = '<div class="table-responsive"><table class="table table-bordered text-center align-middle">';
        $html .= '<thead class="table-dark"><tr><th>Hora</th><th>Lunes</th><th>Martes</th><th>Miércoles</th><th>Jueves</th><th>Viernes</th></tr></thead>';
        $html .= '<tbody>';

        foreach($franjas as $f) {
            $html .= "<tr><td class='table-light'><strong>{$f}</strong></td>";
            if ($f == '10:45-11:15') {
                $html .= '<td colspan="5" class="bg-light text-muted italic">RECREO</td>';
            } else {
                foreach($dias as $d) {
                    $color = $get_cal($f, $d, 'color_modulo') ?: '#ffffff';
                    $siglas = $get_cal($f, $d, 'siglas_modulo');
                    $prof = $get_cal($f, $d, 'nombre_profesor');
                    $html .= "<td style=\"background:{$color}33; min-width:120px; height:80px;\">";
                    if ($siglas) {
                        $html .= "<div class='fw-bold'>{$siglas}</div><div class='small text-muted'>{$prof}</div>";
                    }
                    $html .= "</td>";
                }
            }
            $html .= "</tr>";
        }

        $html .= '</tbody></table></div>';
        return $html;
    }
}