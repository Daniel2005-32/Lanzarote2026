<?php

class HorarioController
{
    static function pintar()
    {
        // Obtener el curso seleccionado (si hay)
        $curso_id = Campo::val('curso_id') ?: 1; // Por defecto 1 DAW A
        
        // Obtener todos los cursos para el selector
        $cursos = self::obtenerCursosDisponibles();
        
        // Obtener datos del horario para el curso seleccionado
        $horario = new Horario();
        $clases = $horario->getHorarioCompleto($curso_id);
        
        // Definir horas únicas del horario
        $horas_unicas = self::obtenerHorasUnicas();
        
        // Mapear días de la semana
        $dias_semana = [
            'L' => 'Lunes',
            'M' => 'Martes', 
            'X' => 'Miércoles',
            'J' => 'Jueves',
            'V' => 'Viernes'
        ];
        
        // Obtener información del curso seleccionado
        $info_curso = self::obtenerInfoCurso($curso_id);
        
        // Generar selector de cursos
        $selector_cursos = self::generarSelectorCursos($cursos, $curso_id);
        
        // Generar la tabla principal
        $tabla_horarios = self::generarTablaHorarios($clases, $horas_unicas, $dias_semana);
        
        // Generar tabla de profesores
        $tabla_profesores = self::generarTablaProfesores($clases);
        
        // JavaScript para cambiar título de página
        $titulo_pagina = "Horarios de " . $info_curso['nombre_completo'];
        $js_titulo = self::generarJSTitulo($titulo_pagina);
        
        return $js_titulo . "
        <div class='container contenido' style='margin-top: 80px;'>
            
            <!-- Selector de cursos -->
            <div class='row mb-4'>
                <div class='col-md-12'>
                    <div class='card shadow'>
                        <div class='card-header bg-primary text-white'>
                            <h4 class='mb-0'><i class='bi bi-funnel'></i> Seleccionar Curso</h4>
                        </div>
                        <div class='card-body'>
                            {$selector_cursos}
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Información del curso -->
            <div class='row mb-4'>
                <div class='col-md-12'>
                    <div class='card'>
                        <div class='card-body'>
                            <h1 class='card-title text-center'>
                                <i class='bi bi-calendar-week'></i> 
                                Horarios de {$info_curso['nombre_completo']}
                            </h1>
                            <div class='row mt-3 text-center'>
                                <div class='col-md-3'>
                                    <p class='mb-1'><strong><i class='bi bi-building'></i> Aula:</strong></p>
                                    <p class='h5'>{$info_curso['aula']}</p>
                                </div>
                                <div class='col-md-3'>
                                    <p class='mb-1'><strong><i class='bi bi-person'></i> Tutor:</strong></p>
                                    <p class='h5'>{$info_curso['tutor']}</p>
                                </div>
                                <div class='col-md-3'>
                                    <p class='mb-1'><strong><i class='bi bi-clock'></i> Horas:</strong></p>
                                    <p class='h5'>" . self::calcularHorasTotales($clases) . "</p>
                                </div>
                                <div class='col-md-3'>
                                    <p class='mb-1'><strong><i class='bi bi-calendar'></i> Clases:</strong></p>
                                    <p class='h5'>" . count($clases) . " sesiones</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Tabla del horario -->
            <div class='row mb-5'>
                <div class='col-md-12'>
                    <div class='card shadow'>
                        <div class='card-header bg-info text-white'>
                            <h4 class='mb-0'><i class='bi bi-table'></i> Horario Semanal - Curso 2023/2024</h4>
                        </div>
                        <div class='card-body'>
                            <div class='table-responsive'>
                                {$tabla_horarios}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Profesores -->
            <div class='row'>
                <div class='col-md-12'>
                    <div class='card shadow'>
                        <div class='card-header bg-success text-white'>
                            <h4 class='mb-0'><i class='bi bi-people'></i> Profesores del Curso</h4>
                        </div>
                        <div class='card-body'>
                            {$tabla_profesores}
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Leyenda -->
            <div class='row mt-4'>
                <div class='col-md-12'>
                    <div class='alert alert-secondary'>
                        <h5><i class='bi bi-info-circle'></i> Información del Horario</h5>
                        <ul class='mb-0'>
                            <li><strong>Horario:</strong> Mañana: 8:00 - 14:00 | Tarde: 15:00 - 21:00</li>
                            <li><strong>Recreos:</strong> Mañana: 10:45 - 11:15 | Tarde: 17:45 - 18:15</li>
                            <li><strong>Actualizado:</strong> " . date('d/m/Y') . "</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>";
    }
    
    static function generarJSTitulo($titulo)
    {
        return "
        <script>
            // Cambiar título de la página
            document.title = '{$titulo} - Centro Educativo';
            
            // Cambiar meta description
            var metaDesc = document.querySelector('meta[name=\"description\"]');
            if (metaDesc) {
                metaDesc.content = 'Horario académico de {$titulo}';
            }
        </script>";
    }
    
    static function obtenerCursosDisponibles()
    {
        $sql = "
            SELECT 
                c.id,
                c.nombre_grado,
                c.curso_numero,
                c.letra,
                CONCAT(c.nombre_grado, ' ', c.curso_numero, c.letra) as nombre_completo,
                a.nombre as aula_asignada,
                COUNT(h.id) as total_clases
            FROM cursos c
            LEFT JOIN modulos m ON c.id = m.curso_asignado
            LEFT JOIN horarios h ON m.id = h.id_modulo
            LEFT JOIN aulas a ON h.id_aula = a.id
            GROUP BY c.id, c.nombre_grado, c.curso_numero, c.letra, a.nombre
            ORDER BY c.nombre_grado, c.curso_numero, c.letra
        ";
        
        $query = new Query($sql);
        
        $cursos = [];
        while ($registro = $query->recuperar()) {
            $cursos[] = $registro;
        }
        
        return $cursos;
    }
    
    static function generarSelectorCursos($cursos, $curso_seleccionado)
    {
        if (empty($cursos)) {
            return '<div class="alert alert-info">No hay cursos disponibles</div>';
        }
        
        $html = '<div class="row g-3">';
        
        foreach ($cursos as $curso) {
            $activo = ($curso['id'] == $curso_seleccionado) ? 'active' : '';
            $badge_color = self::getBadgeColor($curso['nombre_grado']);
            $clases_count = $curso['total_clases'] ?? 0;
            
            $html .= "
            <div class='col-xl-3 col-lg-4 col-md-6 col-sm-6'>
                <a href='/?seccion=horario&curso_id={$curso['id']}' 
                   class='card curso-selector text-decoration-none h-100 {$activo}'>
                    <div class='card-body text-center p-3'>
                        <span class='badge {$badge_color} mb-2'>{$curso['nombre_grado']}</span>
                        <h2 class='display-5 fw-bold mb-2'>{$curso['curso_numero']}{$curso['letra']}</h2>
                        <p class='text-muted mb-2'><small>{$curso['aula_asignada']}</small></p>
                        <div class='d-flex justify-content-center'>
                            <span class='badge bg-secondary'>
                                <i class='bi bi-clock'></i> {$clases_count} clases
                            </span>
                        </div>
                    </div>
                    <div class='card-footer bg-transparent text-center'>
                        <small>Ver horario →</small>
                    </div>
                </a>
            </div>";
        }
        
        $html .= '</div>';
        
        return $html;
    }
    
    static function getBadgeColor($grado)
    {
        $colores = [
            'DAW' => 'bg-primary',
            'SMR' => 'bg-success',
            'DAM' => 'bg-warning',
            'ASIR' => 'bg-danger'
        ];
        
        return $colores[$grado] ?? 'bg-secondary';
    }
    
    static function obtenerInfoCurso($curso_id)
    {
        $sql = "
            SELECT 
                c.id,
                c.nombre_grado,
                c.curso_numero,
                c.letra,
                CONCAT(c.nombre_grado, ' ', c.curso_numero, c.letra) as nombre_completo,
                a.nombre as aula,
                CONCAT(p.nombre, ' ', p.apellidos) as tutor
            FROM cursos c
            LEFT JOIN (
                SELECT DISTINCT h.id_aula, m.curso_asignado 
                FROM horarios h
                JOIN modulos m ON h.id_modulo = m.id
                WHERE m.curso_asignado = '{$curso_id}'
                LIMIT 1
            ) as ha ON c.id = ha.curso_asignado
            LEFT JOIN aulas a ON ha.id_aula = a.id
            LEFT JOIN personas p ON p.tipo = 'P'
            WHERE c.id = '{$curso_id}'
            GROUP BY c.id, c.nombre_grado, c.curso_numero, c.letra, a.nombre, p.nombre, p.apellidos
            LIMIT 1
        ";
        
        $query = new Query($sql);
        $curso = $query->recuperar();
        
        if ($curso) {
            return [
                'id' => $curso['id'],
                'nombre_grado' => $curso['nombre_grado'],
                'curso_numero' => $curso['curso_numero'],
                'letra' => $curso['letra'],
                'nombre_completo' => $curso['nombre_completo'],
                'aula' => $curso['aula'] ?? 'Por asignar',
                'tutor' => $curso['tutor'] ?? 'Sin tutor asignado'
            ];
        }
        
        // Datos por defecto si no se encuentra
        return [
            'id' => $curso_id,
            'nombre_grado' => 'DAW',
            'curso_numero' => 1,
            'letra' => 'A',
            'nombre_completo' => 'DAW 1A',
            'aula' => 'Aula por asignar',
            'tutor' => 'Sin tutor asignado'
        ];
    }
    
    static function obtenerHorasUnicas()
    {
        // Horas de la mañana
        $horas_manana = [
            '08:00-08:55',
            '08:55-09:50', 
            '09:50-10:45',
            '10:45-11:15', // RECREO
            '11:15-12:10',
            '12:10-13:05',
            '13:05-14:00'
        ];
        
        // Horas de la tarde (para cursos con horario extendido)
        $horas_tarde = [
            '15:00-15:55',
            '15:55-16:50',
            '16:50-17:45',
            '17:45-18:15', // RECREO
            '18:15-19:10',
            '19:10-20:05',
            '20:05-21:00'
        ];
        
        // Por ahora solo mostramos mañana
        return $horas_manana;
    }
    
    static function generarTablaHorarios($clases, $horas_unicas, $dias_semana)
    {
        if (empty($clases)) {
            return '<div class="alert alert-warning text-center">No hay horario disponible para este curso</div>';
        }
        
        $html = '<table class="table table-bordered table-hover align-middle text-center">';
        
        // Encabezado
        $html .= '<thead class="table-dark"><tr><th style="width: 120px;">Hora</th>';
        foreach ($dias_semana as $dia_nombre) {
            $html .= "<th>{$dia_nombre}</th>";
        }
        $html .= '</tr></thead><tbody>';
        
        // Filas por hora
        foreach ($horas_unicas as $hora_rango) {
            $html .= "<tr><td class='fw-bold bg-light'>{$hora_rango}</td>";
            
            // Si es recreo
            if ($hora_rango == '10:45-11:15') {
                foreach ($dias_semana as $dia_codigo => $dia_nombre) {
                    $html .= '<td class="table-warning align-middle">
                                <div class="p-2">
                                    <i class="bi bi-cup-hot"></i>
                                    <strong>RECREO</strong>
                                </div>
                              </td>';
                }
                $html .= '</tr>';
                continue;
            }
            
            foreach ($dias_semana as $dia_codigo => $dia_nombre) {
                $celda_encontrada = false;
                
                foreach ($clases as $clase) {
                    $hora_clase = substr($clase['hora_inicio'], 0, 5) . '-' . substr($clase['hora_fin'], 0, 5);
                    
                    if ($clase['dia'] == $dia_codigo && $hora_clase == $hora_rango) {
                        // Estilos CSS para el color del módulo
                        $color_fondo = $clase['color_modulo'] . '20'; // 20% de opacidad
                        $color_borde = $clase['color_modulo'];
                        
                        $html .= "
                        <td style='background-color: {$color_fondo}; border-left: 4px solid {$color_border}'>
                            <div class='clase-info p-2'>
                                <div class='mb-1'>
                                    <span class='badge' style='background-color: {$clase['color_modulo']}'>
                                        <strong>{$clase['siglas_modulo']}</strong>
                                    </span>
                                </div>
                                <div class='mb-1'>
                                    <small><i class='bi bi-person'></i> {$clase['nombre_profesor']}</small>
                                </div>
                                <div>
                                    <small><i class='bi bi-geo-alt'></i> {$clase['nombre_aula']}</small>
                                </div>
                            </div>
                        </td>";
                        
                        $celda_encontrada = true;
                        break;
                    }
                }
                
                // Si no hay clase en esa hora
                if (!$celda_encontrada) {
                    $html .= '<td class="table-light"></td>';
                }
            }
            
            $html .= '</tr>';
        }
        
        $html .= '</tbody></table>';
        return $html;
    }
    
    static function generarTablaProfesores($clases)
    {
        if (empty($clases)) {
            return '<p class="text-muted">No hay información de profesores disponible</p>';
        }
        
        // Agrupar profesores únicos
        $profesores_unicos = [];
        foreach ($clases as $clase) {
            $id_profesor = $clase['id_profesor'];
            $nombre_profesor = $clase['nombre_profesor'];
            
            if (!isset($profesores_unicos[$id_profesor])) {
                $profesores_unicos[$id_profesor] = [
                    'nombre' => $nombre_profesor,
                    'modulos' => [],
                    'siglas' => []
                ];
            }
            
            // Agregar módulo si no existe
            $modulo_key = $clase['siglas_modulo'] . '-' . $clase['nombre_modulo'];
            if (!in_array($modulo_key, $profesores_unicos[$id_profesor]['modulos'])) {
                $profesores_unicos[$id_profesor]['modulos'][] = $modulo_key;
                $profesores_unicos[$id_profesor]['siglas'][] = $clase['siglas_modulo'];
            }
        }
        
        $html = '<div class="row">';
        
        foreach ($profesores_unicos as $profesor) {
            $siglas_html = '';
            foreach ($profesor['siglas'] as $sigla) {
                $siglas_html .= "<span class='badge bg-secondary me-1 mb-1'>{$sigla}</span>";
            }
            
            $html .= "
            <div class='col-md-6 col-lg-4 mb-3'>
                <div class='card h-100'>
                    <div class='card-body'>
                        <h5 class='card-title'><i class='bi bi-person-badge'></i> {$profesor['nombre']}</h5>
                        <div class='mb-2'>
                            {$siglas_html}
                        </div>
                        <ul class='list-unstyled mb-0'>";
            
            foreach ($profesor['modulos'] as $modulo) {
                list($siglas, $nombre) = explode('-', $modulo, 2);
                $html .= "<li><small><i class='bi bi-book'></i> <strong>{$siglas}:</strong> {$nombre}</small></li>";
            }
            
            $html .= "
                        </ul>
                    </div>
                </div>
            </div>";
        }
        
        $html .= '</div>';
        
        if (empty($profesores_unicos)) {
            return '<div class="alert alert-info">No hay información de profesores para este curso</div>';
        }
        
        return $html;
    }
    
    static function calcularHorasTotales($clases)
    {
        $total_minutos = 0;
        foreach ($clases as $clase) {
            $inicio = strtotime($clase['hora_inicio']);
            $fin = strtotime($clase['hora_fin']);
            $total_minutos += ($fin - $inicio) / 60;
        }
        
        $horas = floor($total_minutos / 60);
        $minutos = $total_minutos % 60;
        
        if ($minutos > 0) {
            return "{$horas}h {$minutos}min";
        }
        
        return "{$horas} horas";
    }
}