<?php
// includes/modelos/horario.php

class Horario extends Base
{
    function __construct()
    {
        $this->tabla = 'horarios';
    }
    
    function getHorarioCompleto($curso_id = null)
    {
        $filtro_curso = $curso_id ? "AND m.curso_asignado = '{$curso_id}'" : "";
        
        $sql = "
            SELECT 
                h.dia,
                h.hora_inicio,
                h.hora_fin,
                m.nombre AS nombre_modulo,
                m.siglas AS siglas_modulo,
                m.color AS color_modulo,
                CONCAT(p.nombre, ' ', p.apellidos) AS nombre_profesor,
                p.id AS id_profesor,
                a.nombre AS nombre_aula,
                c.curso_numero,
                c.nombre_grado,
                c.letra
            FROM 
                horarios h
                JOIN modulos m ON h.id_modulo = m.id
                JOIN personas p ON h.id_profesor = p.id
                LEFT JOIN aulas a ON h.id_aula = a.id
                JOIN cursos c ON m.curso_asignado = c.id
            WHERE p.tipo = 'P'
            {$filtro_curso}
            ORDER BY 
                FIELD(h.dia, 'L', 'M', 'X', 'J', 'V'),
                h.hora_inicio
        ";
        
        $query = new Query($sql);
        
        $resultados = [];
        while ($registro = $query->recuperar()) {
            $resultados[] = $registro;
        }
        
        return $resultados;
    }
}