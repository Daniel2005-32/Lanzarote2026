<?php
if (Campo::val('oper') == 'alta' && !defined('BOTON_ENVIAR'))
    define('BOTON_ENVIAR',"<button onclick=\"fetchJSON('/?seccion=ejemplo&oper=alta&modo=ajax','formulario');return false\" class=\"btn btn-primary\">". Idioma::lit('enviar'.Campo::val('oper'))."</button>");


if (Campo::val('modo') == 'ajax' && !defined('BOTON_ENVIAR'))
    define('BOTON_ENVIAR',"<button onclick=\"fetchJSON('/?seccion=ejemplo&oper=".Campo::val('oper')."&id=". Campo::val('id') ."&modo=ajax','formulario');return false\" class=\"btn btn-primary\">". Idioma::lit('enviar'.Campo::val('oper'))."</button>");
elseif(!defined('BOTON_ENVIAR'))
    define('BOTON_ENVIAR',"<button type=\"submit\" class=\"btn btn-primary\">". Idioma::lit('enviar'.Campo::val('oper'))."</button>");

class EjemploController
{

    static $nombree,$letra,$aula,$planta,$nombre,$email,$antiguo,$tutor,$curso,$alumnos,$oper,$id,$paso;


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
                $volver = '';
            break;
        }

      

        $h1cabecera = '';
        if (Campo::val('modo') != 'ajax')
        {
            $h1cabecera = "<h1>". Idioma::lit('titulo'.Campo::val('oper'))." ". Idioma::lit(Campo::val('seccion')) ."</h1>";
        }

      
        return "
        <div class=\"container contenido\">
        <section class=\"page-section ejemplo\" id=\"formulario\">
            {$h1cabecera}
            {$contenido}
        </section>
        </div>
        
        ";


    }

    static function inicializacion_campos()
    {
        self::$paso      = new Hidden(['nombre' => 'paso']);
        self::$oper      = new Hidden(['nombre' => 'oper']);
        self::$id        = new Hidden(['nombre' => 'id']);
        self::$nombree   = new Text(['nombre' => 'nombree']);
        self::$letra = new Select([
            'nombre' => 'letra',
            'placeholder' => false,
            'options' => [
                'lomo derecho' => Idioma::lit('lomo derecho'),
                'lomo izquierdo' => Idioma::lit('lomo izquierdo'),
            ]
        ]);
        self::$aula    = new Number(['nombre' => 'aula']);
        self::$planta = new Select([
            'nombre' => 'planta',
            'placeholder' => false,
            'options' => [
                'primera' => Idioma::lit('primera'),
                'segundo' => Idioma::lit('segundo'),
                'tercera' => Idioma::lit('tercera'),
            ]
        ]);
        self::$nombre    = new Text(['nombre' => 'nombre']);
        self::$email     = new IEmail(['nombre' => 'email']);

        self::$antiguo = new Radio([
            'nombre' => 'antiguo',
            'options' => [
                '2018' => '2018',
                '2019' => '2019',
                '2020' => '2020',
                '2021' => '2021',
                '2022' => '2022',
                '2023' => '2023',
                '2024' => '2024',
                '2025' => '2025',
            ]
        ]);
        self::$tutor   = new Checkbox(['nombre' => 'tutor']);
        self::$curso   = new Select([
            'nombre' => 'curso',
            'options' => (new Curso())->cargar()
        ]);

        Formulario::cargar_elemento(self::$paso);
        Formulario::cargar_elemento(self::$oper);
        Formulario::cargar_elemento(self::$id);
        Formulario::cargar_elemento(self::$nombree);
        Formulario::cargar_elemento(self::$letra);
        Formulario::cargar_elemento(self::$aula);
        Formulario::cargar_elemento(self::$planta);
        Formulario::cargar_elemento(self::$nombre);
        Formulario::cargar_elemento(self::$email);
        Formulario::cargar_elemento(self::$antiguo);
        Formulario::cargar_elemento(self::$tutor);
        Formulario::cargar_elemento(self::$curso);

    }


    static function formulario($boton_enviar='',$errores=[],$mensaje_exito='',$disabled='')
    {
        Formulario::disabled($disabled);

        Campo::val('paso','1');

        
        $html = Formulario::pintar('/?seccion=ejemplo/', $boton_enviar, $mensaje_exito);
        $html .= "
        <script>
            function toggleCurso() {
                let tutor = document.getElementById('id_tutor');
                let curso = document.getElementById('idcurso');
                if(tutor && curso) {
                    let cursoWrapper = curso.closest('.mb-3');
                    if(cursoWrapper) {
                        cursoWrapper.style.display = tutor.checked ? 'block' : 'none';
                    }
                }
            }
            // Ejecutar al cargar la vista
            setTimeout(() => {
                let tutor = document.getElementById('id_tutor');
                if(tutor) {
                    tutor.addEventListener('change', toggleCurso);
                    toggleCurso();
                }
            }, 100);
        </script>
        ";
        return $html;



    }

    static function sincro_form_bbdd($registro)
    {
        Formulario::sincro_form_bbdd($registro);
    }


    static function cons()
    {
        $ejemplo = new Ejemplo();
        $registro = $ejemplo->recuperar(Campo::val('id'));

        self::sincro_form_bbdd($registro);

        return self::formulario('',[],''," disabled=\"disabled\" ");
    }

    static function baja()
    {
        $boton_enviar = BOTON_ENVIAR;
        $errores = [];
        $mensaje_exito='';
        $disabled =" disabled=\"disabled\" ";
        if(!Campo::val('paso'))
        {
            $ejemplo = new Ejemplo();
            $registro = $ejemplo->recuperar(Campo::val('id'));

            self::sincro_form_bbdd($registro);

        }
        else
        {

            $ejemplo = new Ejemplo();

            $datos_actualizar = [];
            $datos_actualizar['fecha_baja'] = date('Ymd');

            $ejemplo->actualizar($datos_actualizar,Campo::val('id'));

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
            $ejemplo = new Ejemplo();
            $registro = $ejemplo->recuperar(Campo::val('id'));


            self::sincro_form_bbdd($registro);

        }
        else
        {

            $numero_errores = Formulario::validacion();

            if(!$numero_errores)
            {
                $ejemplo = new Ejemplo();

                $datos_actualizar = [];
                $datos_actualizar['nombree']   = Campo::val('nombree');
                $datos_actualizar['letra']     = Campo::val('letra');
                $datos_actualizar['aula']      = Campo::val('aula');
                $datos_actualizar['planta']    = Campo::val('planta');
                $datos_actualizar['nombre']    = Campo::val('nombre');
                $datos_actualizar['email']     = Campo::val('email');
                $datos_actualizar['antiguo']   = Campo::val('antiguo');
                $datos_actualizar['tutor']     = (Campo::val('tutor') ? 1 : 0);
                $datos_actualizar['curso']     = (Campo::val('tutor') ? Campo::val('curso') : null);

                $ejemplo->actualizar($datos_actualizar,Campo::val('id'));

                $mensaje_exito = '<p class="centrado alert alert-success" >' . Idioma::lit('operacion_exito') .  '</p>';

                $disabled =" disabled=\"disabled\" ";
                $boton_enviar = '';
            }


        }

        return self::formulario($boton_enviar,$errores,$mensaje_exito,$disabled);
    }

    static function alta()
    {

        /*
            ,nick          VARCHAR(255) NOT NULL
            ,nombre        VARCHAR(255)
            ,apellidos     VARCHAR(255)
            ,email         VARCHAR(255)
            ,password      VARCHAR(255)
        */
        $boton_enviar = BOTON_ENVIAR;
        $errores = [];
        $mensaje_exito='';
        $disabled='';
        if(Campo::val('paso'))
        {

            $numero_errores = Formulario::validacion();

            if(!$numero_errores)
            {
                $nuevo_ejemplo = [];
                $nuevo_ejemplo['nombree']   = Campo::val('nombree');
                $nuevo_ejemplo['letra']     = Campo::val('letra');
                $nuevo_ejemplo['aula']      = Campo::val('aula');
                $nuevo_ejemplo['planta']    = Campo::val('planta');
                $nuevo_ejemplo['nombre']    = Campo::val('nombre');
                $nuevo_ejemplo['email']     = Campo::val('email');
                $nuevo_ejemplo['antiguo']   = Campo::val('antiguo');
                $nuevo_ejemplo['tutor']     = (Campo::val('tutor') ? 1 : 0);
                $nuevo_ejemplo['curso']     = (Campo::val('tutor') ? Campo::val('curso') : null);

                $ejemplo = new Ejemplo();
                $ejemplo->insertar($nuevo_ejemplo);

              
                $mensaje_exito = '<p class="centrado alert alert-success" >' . Idioma::lit('operacion_exito') .  '</p>';

                $disabled =" disabled=\"disabled\" ";
                $boton_enviar = '';
            }


        }

        return self::formulario($boton_enviar,$errores,$mensaje_exito,$disabled);

    }


    static function listado()
    {
        if(is_numeric(Campo::val('pagina')))
        {
            $pagina = Campo::val('pagina');
            $offset = LISTADO_TOTAL_POR_PAGINA * $pagina;
        }
        else{
            $pagina = 0;
            $offset = '0';
        }
        $pagina++;

        $ejemplo = new Ejemplo();

        $datos_consulta = $ejemplo->get_rows([
             'wheremayor' => [
                'fecha_baja' => date('Ymd')
            ]
            ,'limit'  => LISTADO_TOTAL_POR_PAGINA
            ,'offset' => $offset
        ]);

        

        $listado_ejemplo= '';
        $total_registros = 0;
        foreach($datos_consulta as $indice => $registro)
        {

            $botonera = "
                <a onclick=\"fetchJSON('/?seccion=ejemplo&oper=cons&id={$registro['id']}&modo=ajax')\" data-bs-toggle=\"modal\" data-bs-target=\"#ventanaModal\" class=\"btn btn-secondary\"><i class=\"bi bi-search\"></i></a>
                <a onclick=\"fetchJSON('/?seccion=ejemplo&oper=modi&id={$registro['id']}&modo=ajax')\" data-bs-toggle=\"modal\" data-bs-target=\"#ventanaModal\" class=\"btn btn-primary\"><i class=\"bi bi-pencil-square\"></i></a>
                <a onclick=\"fetchJSON('/?seccion=ejemplo&oper=baja&id={$registro['id']}&modo=ajax')\" data-bs-toggle=\"modal\" data-bs-target=\"#ventanaModal\" class=\"btn btn-danger\"><i class=\"bi bi-trash\"></i></a>
            ";

            if (!empty($registro['tutor'])) {
                $botonera .= "
                <a onclick=\"fetchJSON('/?seccion=horario&id_curso={$registro['curso']}&modo=ajax')\" data-bs-toggle=\"modal\" data-bs-target=\"#ventanaModal\" class=\"btn btn-warning\"><i class=\"bi bi-calendar\"></i></a>
                ";
            }

            $listado_ejemplo .= "
                <tr>
                    <th style=\"white-space:nowrap\" scope=\"row\">{$botonera}</th>
                    <td>". ($registro['nombree'] ?? '') ."</td>
                    <td>". ($registro['letra'] ?? '') ."</td>
                    <td>". ($registro['aula'] ?? '') ."</td>
                    <td>". ($registro['planta'] ?? '') ."</td>
                    <td>". ($registro['nombre'] ?? '') ."</td>
                    <td>". ($registro['email'] ?? '') ."</td>
                    <td>". ($registro['antiguo'] ?? '') ."</td>
                    <td>". (!empty($registro['tutor']) ? Idioma::lit('si') : Idioma::lit('no')) ."</td>
                    <td>". ($registro['curso'] ?? '') ."</td>
                    <td>". fmto_fecha($registro['fecha_alta']) . "</td>
                    <td>". fmto_fecha($registro['fecha_baja']) . "</td>
                </tr>
            ";

            $total_registros++;
        }


        $barra_navegacion = Template::navegacion($total_registros,$pagina, 'ejemplo');


        return "
            <table class=\"table\">
            <thead>
                <tr>
                <th scope=\"col\">#</th>
                <th scope=\"col\">Nombree</th>
                <th scope=\"col\">Letra</th>
                <th scope=\"col\">Aula</th>
                <th scope=\"col\">Planta</th>
                <th scope=\"col\">Nombre</th>
                <th scope=\"col\">Email</th>
                <th scope=\"col\">Antiguo</th>
                <th scope=\"col\">Tutor</th>
                <th scope=\"col\">Curso</th>
                <th scope=\"col\">Fecha Alta</th>
                <th scope=\"col\">Fecha Baja</th>
                </tr>
            </thead>
            <tbody>
            {$listado_ejemplo}
            </tbody>
            </table>
            {$barra_navegacion}
            <a onclick=\"fetchJSON('/?seccion=ejemplo&oper=alta&modo=ajax');return false\" data-bs-toggle=\"modal\" data-bs-target=\"#ventanaModal\" class=\"btn btn-primary\"><i class=\"bi bi-file-earmark-plus\"></i> Alta ejemplo</a>
            ";

    }



}