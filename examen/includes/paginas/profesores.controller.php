<?php

if (Campo::val('modo') == 'ajax')
    define('BOTON_ENVIAR',"<button onclick=\"fetchJSON('/profesores/".Campo::val('oper')."/". Campo::val('id') ."?modo=ajax','formulario');return false\" class=\"btn btn-primary\">". Idioma::lit('enviar'.Campo::val('oper'))."</button>");
else
    define('BOTON_ENVIAR',"<button type=\"submit\" class=\"btn btn-primary\">". Idioma::lit('enviar'.Campo::val('oper'))."</button>");



class ProfesoresController{

    static $id,$oper,$id_tutor,$paso,$nombre_modulo,$nombre_tutor;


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

      

        if (Campo::val('modo') != 'ajax')
        {
            $h1cabecera = "<h1>". Idioma::lit('titulo'.Campo::val('oper'))." ". Idioma::lit(Campo::val('seccion')) ."</h1>";
        }

      
        return "
        <div class=\"container contenido\">
        <section class=\"page-section profesores\" id=\"profesores\">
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
        self::$id        = new Text(['nombre' => 'id']);
        self::$nombre_modulo        = new Text(['nombre' => 'nombre_modulo']);
        self::$nombre_tutor      = new Text(['nombre' => 'nombre_tutor']);

        Formulario::cargar_elemento(self::$paso);
        Formulario::cargar_elemento(self::$oper);
        Formulario::cargar_elemento(self::$id);
        Formulario::cargar_elemento(self::$nombre_modulo);
        Formulario::cargar_elemento(self::$nombre_tutor);

    }


    static function formulario($boton_enviar='',$errores=[],$mensaje_exito='',$disabled='')
    {
        Formulario::disabled($disabled);

        Campo::val('paso','1');

        return Formulario::pintar('/profesores/',$boton_enviar,$mensaje_exito);

    }

    static function sincro_form_bbdd($registro)
    {
        Formulario::sincro_form_bbdd($registro);
    }


    static function cons()
    {
        $curso = new Curso();
        $registro = $curso->recuperar(Campo::val('id'));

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
            $profesor = new Profesor();
            $registro = $profesor->recuperar(Campo::val('id'));

            self::sincro_form_bbdd($registro);

        }
        else
        {

            $curso = new Curso();

            $datos_actualizar = [];
            $datos_actualizar['fecha_baja'] = date('Ymd');

            $curso->actualizar($datos_actualizar,Campo::val('id'));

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
            $curso = new Curso();
            $registro = $Curso->recuperar(Campo::val('id'));


            self::sincro_form_bbdd($registro);

        }
        else
        {

            $numero_errores = Formulario::validacion();

            if(!$numero_errores)
            {
                $curso= new Profesor();

                $datos_actualizar = [];
                $datos_actualizar['id']      = Campo::val('id');
                $datos_actualizar['nombre_modulo']    = Campo::val('nombre_modulo');
                $datos_actualizar['nombre_tutor'] = Campo::val('nombre_tutor');

                $profesor->actualizar($datos_actualizar,Campo::val('id'));

                $mensaje_exito = '<p class="centrado alert alert-success" >' . Idioma::lit('operacion_exito') .  '</p>';

                $disabled =" disabled=\"disabled\" ";
                $boton_enviar = '';
            }


        }

        return self::formulario($boton_enviar,$errores,$mensaje_exito,$disabled);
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
                $nuevo_curso = [];
                $nuevo_curso['id']      = Campo::val('nick');
                $nuevo_curso['nombre_modulo']    = Campo::val('nombre_modulo');
                $nuevo_curso['nombre_tutor'] = Campo::val('nombre_tutor');

                $usuario = new Usuario();
                $usuario->insertar($nuevo_curso);

              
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
            $offset = '0';
        }
        $pagina++;

        $usuario = new Usuario();

        $datos_consulta = $usuario->get_rows([
             'wheremayor' => [
                'fecha_baja' => date('Ymd')
            ]
            ,'limit'  => LISTADO_TOTAL_POR_PAGINA
            ,'offset' => $offset
        ]);

        


        $listado_usuarios= '';
        $total_registros = 0;
        foreach($datos_consulta as $indice => $registro)
        {

            $botonera = "
                <a onclick=\"fetchJSON('/profesores/cons/{$registro['id']}?modo=ajax')\" data-bs-toggle=\"modal\" data-bs-target=\"#ventanaModal\" class=\"btn btn-secondary\"><i class=\"bi bi-search\"></i></a>
                <a onclick=\"fetchJSON('/profesores/modi/{$registro['id']}?modo=ajax')\" data-bs-toggle=\"modal\" data-bs-target=\"#ventanaModal\" class=\"btn btn-primary\"><i class=\"bi bi-pencil-square\"></i></a>
                <a onclick=\"fetchJSON('/profesores/baja/{$registro['id']}?modo=ajax')\" data-bs-toggle=\"modal\" data-bs-target=\"#ventanaModal\" class=\"btn btn-danger\"><i class=\"bi bi-trash\"></i></a>
            ";

            $listado_usuarios .= "
                <tr>
                    <th style=\"white-space:nowrap\" scope=\"row\">{$botonera}</th>
                    <td>{$registro['nick']}</td>
                    <td>{$registro['nombre']}</td>
                    <td>{$registro['apellidos']}</td>
                    <td>{$registro['email']}</td>
                    <td>". fmto_fecha($registro['fecha_alta']) . "</td>
                    <td>". fmto_fecha($registro['fecha_baja']) . "</td>
                </tr>
            ";

            $total_registros++;
        }


        $barra_navegacion = Template::navegacion($total_registros,$pagina);


        return "
            <table class=\"table\">
            <thead>
                <tr>
                <th scope=\"col\">#</th>
                <th scope=\"col\">ID</th>
                <th scope=\"col\">nombre_modulo</th>
                <th scope=\"col\">nombre_tutor</th>
                <th scope=\"col\">id_tutor</th>
                <th scope=\"col\">Fecha Alta</th>
                <th scope=\"col\">Fecha Baja</th>
                </tr>
            </thead>
            <tbody>
            {$listado_usuarios}
            </tbody>
            </table>
            {$barra_navegacion}
            <a onclick=\"fetchJSON('/profesores/alta/{$registro['id']}?modo=ajax')\" data-bs-toggle=\"modal\" data-bs-target=\"#ventanaModal\" class=\"btn btn-primary\"><i class=\"bi bi-file-earmark-plus\"></i> Alta usuario</a>
            ";

    }



}

?>