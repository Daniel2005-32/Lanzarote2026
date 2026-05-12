<?php

class HorarioController
{
    static $id, $oper, $paso, $dia, $hora_inicio, $hora_fin, $id_modulo, $id_profesor, $id_aula;

    static function pintar()
    {
        $id_curso = Campo::val('id_curso') ?: 1;
        
        self::inicializacion_campos();

        switch(Campo::val('oper'))
        {
            case 'alta':
                return self::alta();
            break;
            default:
                return self::listado($id_curso);
            break;
        }
    }

    static function inicializacion_campos()
    {
        self::$paso        = new Hidden(['nombre' => 'paso']);
        self::$oper        = new Hidden(['nombre' => 'oper']);
        self::$id          = new Hidden(['nombre' => 'id']);
        self::$dia         = new Select(['nombre' => 'dia']);
        self::$hora_inicio = new Text(['nombre' => 'hora_inicio']);
        self::$hora_fin    = new Text(['nombre' => 'hora_fin']);
        self::$id_modulo   = new Select(['nombre' => 'id_modulo']);
        self::$id_profesor = new Select(['nombre' => 'id_profesor']);
        self::$id_aula     = new Select(['nombre' => 'id_aula']);

        self::$dia->options = [
            'L' => 'Lunes',
            'M' => 'Martes',
            'X' => 'Miércoles',
            'J' => 'Jueves',
            'V' => 'Viernes'
        ];

        Formulario::cargar_elemento(self::$paso);
        Formulario::cargar_elemento(self::$oper);
        Formulario::cargar_elemento(self::$id);
        Formulario::cargar_elemento(self::$dia);
        Formulario::cargar_elemento(self::$hora_inicio);
        Formulario::cargar_elemento(self::$hora_fin);
        Formulario::cargar_elemento(self::$id_modulo);
        Formulario::cargar_elemento(self::$id_profesor);
        Formulario::cargar_elemento(self::$id_aula);
    }

    static function listado($id_curso)
    {
        $cursos_raw = (new Curso())->cargar();
        $cursos = [];
        foreach($cursos_raw as $id => $nombre) {
            $cursos[] = ['id' => $id, 'nombre' => $nombre];
        }
        
        $selector_html = '<div class="mb-4"><form method="GET" class="row g-3">';
        $selector_html .= '<input type="hidden" name="seccion" value="horario">';
        $selector_html .= '<div class="col-auto"><label class="col-form-label">Seleccionar Curso:</label></div>';
        $selector_html .= '<div class="col-auto"><select name="id_curso" class="form-select" onchange="this.form.submit()">';
        foreach($cursos as $c) {
            $selected = ($c['id'] == $id_curso) ? 'selected' : '';
            $selector_html .= "<option value=\"{$c['id']}\" {$selected}>{$c['nombre']}</option>";
        }
        $selector_html .= '</select></div>';
        $selector_html .= '<div class="col-auto"><button type="button" onclick="fetchJSON(\'/?seccion=horario&oper=alta&modo=ajax\')" data-bs-toggle="modal" data-bs-target="#ventanaModal" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Añadir Entrada</button></div>';
        $selector_html .= '</form></div>';

        $calendario_html = self::pintar_calendario($id_curso);

        return "
            <div class=\"container contenido\">
                <section class=\"page-section horario\">
                    <h1>Horarios</h1>
                    {$selector_html}
                    {$calendario_html}
                </section>
            </div>";
    }

    static function alta()
    {
        $mensaje_exito = '';
        if (Campo::val('paso')) {
            $nuevo = [
                'dia' => Campo::val('dia'),
                'hora_inicio' => Campo::val('hora_inicio'),
                'hora_fin' => Campo::val('hora_fin'),
                'id_modulo' => Campo::val('id_modulo'),
                'id_profesor' => Campo::val('id_profesor'),
                'id_aula' => Campo::val('id_aula')
            ];
            $horario = new Horario();
            $horario->insertar($nuevo);
            $mensaje_exito = '<div class="alert alert-success">Horario añadido con éxito</div>';
        }

        // Cargar opciones
        $q_modulos = new Query("SELECT id, nombre FROM modulos");
        $opt_modulos = ['' => '-- Seleccione Módulo --'];
        while($r = $q_modulos->recuperar()) $opt_modulos[$r['id']] = $r['nombre'];
        self::$id_modulo->options = $opt_modulos;

        $q_profesores = new Query("SELECT id, nombre, apellidos FROM usuarios WHERE tipo_profesor IS NOT NULL");
        $opt_profesores = ['' => '-- Seleccione Profesor --'];
        while($r = $q_profesores->recuperar()) $opt_profesores[$r['id']] = $r['nombre'] . ' ' . $r['apellidos'];
        self::$id_profesor->options = $opt_profesores;

        $q_aulas = new Query("SELECT id, nombre FROM aulas");
        $opt_aulas = ['' => '-- Seleccione Aula --'];
        while($r = $q_aulas->recuperar()) $opt_aulas[$r['id']] = $r['nombre'];
        self::$id_aula->options = $opt_aulas;

        $btn = "<button onclick=\"fetchJSON('/?seccion=horario&oper=alta&paso=1&modo=ajax','formulario');return false\" class=\"btn btn-primary\">Guardar</button>";
        
        return '<div id="formulario">' . $mensaje_exito . Formulario::pintar('/?seccion=horario', $btn) . '</div>';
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
                CONCAT(u.nombre, ' ', u.apellidos) AS nombre_profesor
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
            '10:45-11:15', // Recreo
            '11:15-12:10',
            '12:10-13:05',
            '13:05-14:00'
        ];

        $dias = ['L', 'M', 'X', 'J', 'V'];
        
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
