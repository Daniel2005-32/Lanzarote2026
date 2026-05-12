<?php
if (Campo::val('oper') == 'alta')
    define('BOTON_ENVIAR',"<button onclick=\"fetchJSON('/profesor/alta?modo=ajax','formulario');return false\" class=\"btn btn-primary\">". Idioma::lit('enviar'.Campo::val('oper'))."</button>");

if (Campo::val('modo') == 'ajax')
    define('BOTON_ENVIAR',"<button onclick=\"fetchJSON('/profesor/".Campo::val('oper')."/". Campo::val('id') ."?modo=ajax','formulario');return false\" class=\"btn btn-primary\">". Idioma::lit('enviar'.Campo::val('oper'))."</button>");
else
    define('BOTON_ENVIAR',"<button type=\"submit\" class=\"btn btn-primary\">". Idioma::lit('enviar'.Campo::val('oper'))."</button>");

class ProfesorController
{
    static $id, $oper, $paso, $nombre, $email, $es_tutor, $curso_id, $tipo_profesor;

    static function pintar()
    {
        $contenido = '';

        self::inicializacion_campos();

        switch(Campo::val('oper'))
        {
            case 'cons':
                $contenido = self::cons();
            break;
            case 'modi':
                $contenido = self::modi();
            break;
            case 'baja':
                $contenido = self::baja();
            break;
            case 'alta':
                $contenido = self::alta();
            break;
            default:
                $contenido = self::listado();
            break;
        }

        if (Campo::val('modo') != 'ajax')
        {
            $h1cabecera = "<h1>". Idioma::lit('titulo'.Campo::val('oper'))." ". Idioma::lit('profesor') ."</h1>";
        }

        return "
        <div class=\"container contenido\">
        <section class=\"page-section profesor\" id=\"formulario\">
            {$h1cabecera}
            {$contenido}
        </section>
        </div>";
    }

    static function inicializacion_campos()
    {

        self::$paso          = new Hidden(['nombre' => 'paso']);
        self::$oper          = new Hidden(['nombre' => 'oper']);
        self::$id            = new Text(['nombre' => 'id']);
        self::$nombre        = new Text(['nombre' => 'nombre']);
        self::$email         = new IEmail(['nombre' => 'email']);
        self::$es_tutor      = new Checkbox(['nombre' => 'es_tutor']);
        self::$tipo_profesor = new Select(['nombre' => 'tipo_profesor']);
        self::$curso_id      = new Select(['nombre' => 'curso_id']);

        self::$tipo_profesor->options = [
            '' => '-- Seleccione tipo --',
            'titular' => Idioma::lit('titular'),
            'interino' => Idioma::lit('interino'),
            'sustituto' => Idioma::lit('sustituto'),
            'colaborador' => Idioma::lit('colaborador')
        ];

        Formulario::cargar_elemento(self::$paso);
        Formulario::cargar_elemento(self::$oper);
        Formulario::cargar_elemento(self::$id);
        Formulario::cargar_elemento(self::$nombre);
        Formulario::cargar_elemento(self::$email);
        Formulario::cargar_elemento(self::$es_tutor);
        Formulario::cargar_elemento(self::$tipo_profesor);
        Formulario::cargar_elemento(self::$curso_id);
    }

    static function formulario($boton_enviar='',$errores=[],$mensaje_exito='',$disabled='')
    {
        Formulario::disabled($disabled);

        Campo::val('paso','1');

        // Configurar opciones para curso_id
        $profesor = new Profesor();
        $cursos = $profesor->getCursos(); // Método para obtener cursos
        
        $opciones = ['' => '-- Seleccione curso --'];
        if ($cursos) {
            foreach($cursos as $curso) {
                $opciones[$curso['id']] = $curso['nombre'];
            }
        }
        
        self::$curso_id->options = $opciones;

        return Formulario::pintar('/profesor/', $boton_enviar, $mensaje_exito);
    }



    static function sincro_form_bbdd($registro)
    {
        Formulario::sincro_form_bbdd($registro);
    }

    static function cons()
    {
        $profesor = new Profesor();
        $registro = $profesor->recuperar(Campo::val('id'));

        self::sincro_form_bbdd($registro);

    }

    static function baja()
    {
        $boton_enviar = BOTON_ENVIAR;
        $errores = [];
        $mensaje_exito='';
        $disabled =" disabled=\"disabled\" ";
        
        if(!Campo::val('paso'))
        {
            $profesor = new Profesor();
            $registro = $profesor->recuperar(Campo::val('id'));

            self::sincro_form_bbdd($registro);
        }
        else
        {
            $profesor = new Profesor();
            $datos_actualizar = [];
            $datos_actualizar['fecha_baja'] = date('Ymd');
            $datos_actualizar['usuario_modi'] = $_SESSION['usuario'] ?? 'admin';

            $profesor->actualizar($datos_actualizar, Campo::val('id'));

            $mensaje_exito = '<p class="centrado alert alert-success" >' . Idioma::lit('operacion_exito') .  '</p>';

            $boton_enviar = '';
        }

        return self::formulario($boton_enviar,$errores,$mensaje_exito,$disabled);
    }

    static function modi()
    {
        $boton_enviar = BOTON_ENVIAR;
        $errores = [];
        $mensaje_exito='';
        $disabled='';
        
        if(!Campo::val('paso'))
        {
            $profesor = new Profesor();
            $registro = $profesor->recuperar(Campo::val('id'));

            self::sincro_form_bbdd($registro);
        }
        else
        {
            $numero_errores = Formulario::validacion();

            if(!$numero_errores)
            {
                $profesor = new Profesor();

                $datos_actualizar = [];
                $datos_actualizar['nombre']         = Campo::val('nombre');
                $datos_actualizar['email']          = Campo::val('email');
                $datos_actualizar['es_tutor']       = Campo::val('es_tutor') ? 1 : 0;
                $datos_actualizar['tipo_profesor']  = Campo::val('tipo_profesor');
                $datos_actualizar['curso_id']       = Campo::val('curso_id');
                $datos_actualizar['usuario_modi']   = $_SESSION['usuario'] ?? 'admin';

                $profesor->actualizar($datos_actualizar, Campo::val('id'));

                $mensaje_exito = '<p class="centrado alert alert-success" >' . Idioma::lit('operacion_exito') .  '</p>';

                $disabled =" disabled=\"disabled\" ";
                $boton_enviar = '';
            }
        }
    }

    static function alta()
    {
        $boton_enviar = BOTON_ENVIAR;
        $errores = [];
        $mensaje_exito='';
        $disabled='';
        
        if(Campo::val('paso'))
        {
            $numero_errores = Formulario::validacion();

            if(!$numero_errores)
            {
                $nuevo_profesor = [];
                $nuevo_profesor['nombre']         = Campo::val('nombre');
                $nuevo_profesor['email']          = Campo::val('email');
                $nuevo_profesor['es_tutor']       = Campo::val('es_tutor') ? 1 : 0;
                $nuevo_profesor['tipo_profesor']  = Campo::val('tipo_profesor');
                $nuevo_profesor['curso_id']       = Campo::val('curso_id');
                $nuevo_profesor['fecha_alta']     = date('Ymd');
                $nuevo_profesor['usuario_alta']   = $_SESSION['usuario'] ?? 'admin';

                $profesor = new Profesor();
                $id_nuevo = $profesor->insertar($nuevo_profesor);

                $mensaje_exito = '<p class="centrado alert alert-success" >' . Idioma::lit('operacion_exito') .  '</p>';

                $disabled =" disabled=\"disabled\" ";
                $boton_enviar = '';
            }
        }

    }

    static function listado()
    {
        if(is_numeric(Campo::val('pagina')))
        {
            $pagina = Campo::val('pagina');
            $offset = LISTADO_TOTAL_POR_PAGINA * $pagina;
        }
        else{
            $offset = '0';
        }
        $pagina++;

        $profesor = new Profesor();

        $datos_consulta = $profesor->get_rows([
            'wheremayor' => [
                'fecha_baja' => date('Ymd')
            ]
            ,'limit'  => LISTADO_TOTAL_POR_PAGINA
            ,'offset' => $offset
        ]);

        $listado_profesores= '';
        $total_registros = 0;
        
        foreach($datos_consulta as $indice => $registro)
        {
            $botonera = "
                <a onclick=\"fetchJSON('/profesor/cons/{$registro['id']}?modo=ajax')\" 
                   data-bs-toggle=\"modal\" 
                   data-bs-target=\"#ventanaModal\" 
                   class=\"btn btn-secondary btn-sm\">
                   <i class=\"bi bi-search\"></i>
                </a>
                <a onclick=\"fetchJSON('/profesor/modi/{$registro['id']}?modo=ajax')\" 
                   data-bs-toggle=\"modal\" 
                   data-bs-target=\"#ventanaModal\" 
                   class=\"btn btn-primary btn-sm\">
                   <i class=\"bi bi-pencil-square\"></i>
                </a>
                <a onclick=\"fetchJSON('/profesor/baja/{$registro['id']}?modo=ajax')\" 
                   data-bs-toggle=\"modal\" 
                   data-bs-target=\"#ventanaModal\" 
                   class=\"btn btn-danger btn-sm\">
                   <i class=\"bi bi-trash\"></i>
                </a>
            ";


            $icono_tutor = $registro['es_tutor'] == 1 ? 
                '<span class="badge bg-warning" title="' . Idioma::lit('es_tutor') . '"><i class="bi bi-person-check"></i></span>' : 
                '';

            $listado_profesores .= "
                <tr id=\"fila-{$registro['id']}\">
                    <td style=\"white-space:nowrap\">
                        {$boton_horario} {$botonera}
                    </td>
                    <td>{$registro['nombre']} {$icono_tutor}</td>
                    <td>{$registro['email']}</td>
                    <td>" . ($registro['es_tutor'] == 1 ? Idioma::lit('si') : Idioma::lit('no')) . "</td>
                    <td>" . Idioma::lit($registro['tipo_profesor'] ?? '') . "</td>
                    <td>" . fmto_fecha($registro['fecha_alta']) . "</td>
                </tr>
                <tr class=\"d-none\" id=\"horario-{$registro['id']}\">
                    <td colspan=\"6\" class=\"p-3 bg-light\">
                        <div id=\"contenido-horario-{$registro['id']}\">
                            " . Idioma::lit('cargando') . "
                        </div>
                    </td>
                </tr>
            ";

            $total_registros++;
        }

        $barra_navegacion = Template::navegacion($total_registros, $pagina, 'profesor');

        return "
            <table class=\"table table-striped\">
            <thead>
                <tr>
                <th scope=\"col\">" . Idioma::lit('acciones') . "</th>
                <th scope=\"col\">" . Idioma::lit('nombre') . "</th>
                <th scope=\"col\">" . Idioma::lit('email') . "</th>
                <th scope=\"col\">" . Idioma::lit('es_tutor') . "</th>
                <th scope=\"col\">" . Idioma::lit('tipo_profesor') . "</th>
                <th scope=\"col\">" . Idioma::lit('fecha_alta') . "</th>
                </tr>
            </thead>
            <tbody>
            {$listado_profesores}
            </tbody>
            </table>
            {$barra_navegacion}
            {$script}
            <a onclick=\"fetchJSON('/profesor/alta?modo=ajax');return false\" 
               data-bs-toggle=\"modal\" 
               data-bs-target=\"#ventanaModal\" 
               class=\"btn btn-primary\">
               <i class=\"bi bi-file-earmark-plus\"></i> " . Idioma::lit('alta_profesor') . "
            </a>
            ";
    }
}